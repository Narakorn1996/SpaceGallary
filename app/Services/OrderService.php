<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;

/**
 * Transactional Enquiries, Orders, Reservations & Append-Only Manual Payment Ledger
 * (Phase 05C / P1 — Batch C #11).
 */
class OrderService
{
    private ConnectionInterface $db;
    private AuditService $audit;

    private const FULFILLMENT_STATES = ['Not Started', 'Preparing', 'Shipped', 'Delivered', 'Collected'];

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->audit = new AuditService();
    }

    public function isRuntimeGrantReady(): bool
    {
        try {
            $dbName = $this->db->getDatabase();
            $row = $this->db->query(
                "SELECT COUNT(*) AS c FROM information_schema.TABLE_PRIVILEGES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'orders' AND PRIVILEGE_TYPE = 'SELECT'",
                [$dbName]
            )->getRowArray();
            return ((int) ($row['c'] ?? 0)) > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getState(): array
    {
        if (! $this->isRuntimeGrantReady()) {
            return [
                'grantReady'   => false,
                'metrics'      => $this->emptyMetrics(),
                'enquiries'    => [],
                'orders'       => [],
                'orderItems'   => [],
                'payments'     => [],
                'reservations' => [],
                'history'      => [],
            ];
        }

        $enquiries = $this->db->table('enquiries e')
            ->select('e.*, a.artwork_code, c.customer_code, o.order_code AS converted_order_code')
            ->join('artworks a', 'a.id = e.artwork_id', 'left')
            ->join('customers c', 'c.id = e.customer_id', 'left')
            ->join('orders o', 'o.id = e.converted_order_id', 'left')
            ->orderBy('e.id', 'DESC')
            ->get()
            ->getResultArray();

        $orders = $this->db->table('orders o')
            ->select('o.*, c.customer_code')
            ->join('customers c', 'c.id = o.customer_id', 'left')
            ->orderBy('o.id', 'DESC')
            ->get()
            ->getResultArray();

        $items = $this->db->table('order_items')->orderBy('id', 'ASC')->get()->getResultArray();
        $payments = $this->db->table('payment_records p')
            ->select('p.*, o.order_code')
            ->join('orders o', 'o.id = p.order_id', 'left')
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();
        $reservations = $this->db->table('artwork_reservations')->orderBy('id', 'DESC')->get()->getResultArray();
        $history = $this->db->table('order_status_history')->orderBy('id', 'DESC')->limit(200)->get()->getResultArray();

        $newEnq = 0;
        foreach ($enquiries as $e) {
            if (($e['enquiry_status'] ?? '') === 'New') {
                $newEnq++;
            }
        }
        $activeOrders = 0;
        $confirmedSales = 0;
        $outstanding = 0;
        foreach ($orders as $o) {
            if (in_array($o['order_status'], ['Pending', 'Confirmed'], true)) {
                $activeOrders++;
            }
            if (! empty($o['sale_confirmed']) && $o['order_status'] !== 'Cancelled') {
                $confirmedSales += (int) $o['total_cents'];
            }
            if ($o['order_status'] !== 'Cancelled') {
                $bal = max(0, (int) $o['total_cents'] - ((int) $o['paid_cents'] - (int) $o['refunded_cents']));
                $outstanding += $bal;
            }
        }
        $reservedArtworks = 0;
        foreach ($reservations as $r) {
            if (($r['status'] ?? '') === 'Active') {
                $reservedArtworks++;
            }
        }
        $netPayments = 0;
        foreach ($payments as $p) {
            if ($p['record_type'] === 'Payment') {
                $netPayments += (int) $p['amount_cents'];
            } else {
                $netPayments -= (int) $p['amount_cents'];
            }
        }

        return [
            'grantReady'   => true,
            'metrics'      => [
                'totalEnquiries'           => count($enquiries),
                'newEnquiries'             => $newEnq,
                'activeOrders'             => $activeOrders,
                'reservedArtworks'         => $reservedArtworks,
                'confirmedSalesCents'      => $confirmedSales,
                'outstandingBalancesCents' => $outstanding,
                'netRecordedPaymentsCents' => $netPayments,
            ],
            'enquiries'    => $enquiries,
            'orders'       => $orders,
            'orderItems'   => $items,
            'payments'     => $payments,
            'reservations' => $reservations,
            'history'      => $history,
        ];
    }

    public function saveQuote(int $enquiryId, int $amountCents, string $notes, int $actorId): void
    {
        $this->assertGrantReady();
        if ($amountCents <= 0) {
            throw new \InvalidArgumentException('Quotation amount (USD) must be greater than zero.');
        }
        $this->runTx(function () use ($enquiryId, $amountCents, $notes, $actorId): void {
            $e = $this->db->query('SELECT * FROM enquiries WHERE id = ? FOR UPDATE', [$enquiryId])->getRowArray();
            if (! $e) {
                throw new \RuntimeException('Enquiry not found.');
            }
            if (in_array($e['enquiry_status'], ['Converted', 'Closed'], true)) {
                throw new \RuntimeException('Cannot quote a converted or closed enquiry.');
            }
            $now = AuditService::utcNow();
            $this->db->table('enquiries')->where('id', $enquiryId)->update([
                'enquiry_status'      => 'Quoted',
                'quoted_amount_cents' => $amountCents,
                'quoted_currency'     => 'USD',
                'quote_notes'         => trim($notes) ?: null,
                'quoted_at'           => $now,
                'updated_by'          => $actorId,
                'updated_at'          => $now,
            ]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'enquiries', 'entity_id' => (string) $e['enquiry_code'],
                'action' => 'quote', 'new_values' => ['amount_cents' => $amountCents, 'currency' => 'USD'],
            ]);
        });
    }

    public function logContact(int $enquiryId, string $note, int $actorId): void
    {
        $this->assertGrantReady();
        $this->runTx(function () use ($enquiryId, $note, $actorId): void {
            $e = $this->db->query('SELECT * FROM enquiries WHERE id = ? FOR UPDATE', [$enquiryId])->getRowArray();
            if (! $e) {
                throw new \RuntimeException('Enquiry not found.');
            }
            $now = AuditService::utcNow();
            $prev = trim((string) ($e['internal_notes'] ?? ''));
            $entry = '[' . substr($now, 0, 19) . ' UTC] ' . (trim($note) ?: 'Contact logged');
            $nextStatus = $e['enquiry_status'] === 'New' ? 'Contacted' : $e['enquiry_status'];
            $this->db->table('enquiries')->where('id', $enquiryId)->update([
                'enquiry_status' => $nextStatus,
                'internal_notes' => $prev === '' ? $entry : ($prev . "\n" . $entry),
                'updated_by'     => $actorId,
                'updated_at'     => $now,
            ]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'enquiries', 'entity_id' => (string) $e['enquiry_code'],
                'action' => 'contact', 'new_values' => ['status' => $nextStatus, 'note' => $entry],
            ]);
        });
    }

    public function convertToOrder(int $enquiryId, int $actorId): string
    {
        $this->assertGrantReady();
        $orderCode = '';
        $this->runTx(function () use ($enquiryId, $actorId, &$orderCode): void {
            $e = $this->db->query('SELECT * FROM enquiries WHERE id = ? FOR UPDATE', [$enquiryId])->getRowArray();
            if (! $e) {
                throw new \RuntimeException('Enquiry not found.');
            }
            if ($e['enquiry_status'] === 'Converted' || ! empty($e['converted_order_id'])) {
                throw new \RuntimeException('Enquiry is already converted to an order.');
            }
            $now = AuditService::utcNow();
            $orderCode = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));
            $total = (int) ($e['quoted_amount_cents'] ?? 0);

            $this->db->table('orders')->insert([
                'order_code'         => $orderCode,
                'source_type'        => 'enquiry',
                'enquiry_id'         => $enquiryId,
                'customer_id'        => $e['customer_id'] ?? null,
                'buyer_name'         => (string) $e['contact_name'],
                'buyer_email'        => $e['contact_email'] ?? null,
                'buyer_phone'        => $e['contact_phone'] ?? null,
                'currency'           => 'USD',
                'total_cents'        => $total,
                'paid_cents'         => 0,
                'refunded_cents'     => 0,
                'order_status'       => 'Pending',
                'payment_status'     => 'Unpaid',
                'fulfillment_status' => 'Not Started',
                'sale_confirmed'     => 0,
                'revision'           => 1,
                'created_by'         => $actorId,
                'created_at'         => $now,
            ]);
            $orderId = (int) $this->db->insertID();

            $this->db->table('order_items')->insert([
                'order_id'               => $orderId,
                'artwork_id'             => $e['artwork_id'] ?? null,
                'artwork_title_snapshot' => (string) ($e['artwork_title_snapshot'] ?: 'Artwork Item'),
                'quantity'               => 1,
                'unit_price_cents'       => $total,
                'line_total_cents'       => $total,
                'created_by'             => $actorId,
                'created_at'             => $now,
            ]);

            $this->logStatusHistory($orderId, 'order_status', null, 'Pending', 'Converted from ' . $e['enquiry_code'], $actorId, $now);

            $this->db->table('enquiries')->where('id', $enquiryId)->update([
                'enquiry_status'     => 'Converted',
                'converted_order_id' => $orderId,
                'updated_by'         => $actorId,
                'updated_at'         => $now,
            ]);

            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'orders', 'entity_id' => $orderCode,
                'action' => 'convert_from_enquiry', 'new_values' => ['enquiry_code' => $e['enquiry_code'], 'total_cents' => $total],
            ]);
        });
        return $orderCode;
    }

    public function closeEnquiry(int $enquiryId, string $note, int $actorId): void
    {
        $this->assertGrantReady();
        $this->runTx(function () use ($enquiryId, $note, $actorId): void {
            $e = $this->db->query('SELECT * FROM enquiries WHERE id = ? FOR UPDATE', [$enquiryId])->getRowArray();
            if (! $e) {
                throw new \RuntimeException('Enquiry not found.');
            }
            $now = AuditService::utcNow();
            $this->db->table('enquiries')->where('id', $enquiryId)->update([
                'enquiry_status' => 'Closed',
                'internal_notes' => trim(((string) ($e['internal_notes'] ?? '')) . "\n[Closed] " . trim($note)),
                'updated_by'     => $actorId,
                'updated_at'     => $now,
            ]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'enquiries', 'entity_id' => (string) $e['enquiry_code'],
                'action' => 'close', 'new_values' => ['note' => trim($note)],
            ]);
        });
    }

    public function reserveArtworks(int $orderId, int $actorId): int
    {
        $this->assertGrantReady();
        $count = 0;
        $this->runTx(function () use ($orderId, $actorId, &$count): void {
            $o = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (! $o || $o['order_status'] === 'Cancelled') {
                throw new \RuntimeException('Cannot reserve artworks for missing or cancelled order.');
            }
            $items = $this->db->table('order_items')->where('order_id', $orderId)->get()->getResultArray();
            $now = AuditService::utcNow();
            $until = gmdate('Y-m-d H:i:s', time() + 7 * 86400) . '.000000';
            foreach ($items as $it) {
                $awId = (int) ($it['artwork_id'] ?? 0);
                if ($awId <= 0) {
                    continue;
                }
                $exists = $this->db->table('artwork_reservations')->where(['order_id' => $orderId, 'artwork_id' => $awId, 'status' => 'Active'])->countAllResults();
                if ($exists > 0) {
                    continue;
                }
                $this->db->table('artwork_reservations')->insert([
                    'reservation_code' => 'RSV-' . strtoupper(bin2hex(random_bytes(4))),
                    'order_id'         => $orderId,
                    'artwork_id'       => $awId,
                    'status'           => 'Active',
                    'reserved_until'   => $until,
                    'created_by'       => $actorId,
                    'created_at'       => $now,
                ]);
                $this->db->table('artworks')->where('id', $awId)->update(['status' => 'reserved', 'updated_by' => $actorId, 'updated_at' => $now]);
                $count++;
            }
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'orders', 'entity_id' => (string) $o['order_code'],
                'action' => 'reserve_artworks', 'new_values' => ['reserved_count' => $count],
            ]);
        });
        return $count;
    }

    public function confirmSale(int $orderId, int $actorId): void
    {
        $this->assertGrantReady();
        $this->runTx(function () use ($orderId, $actorId): void {
            $o = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (! $o || $o['order_status'] === 'Cancelled') {
                throw new \RuntimeException('Cannot confirm sale on missing or cancelled order.');
            }
            $now = AuditService::utcNow();
            $this->db->table('orders')->where('id', $orderId)->update([
                'order_status'   => 'Confirmed',
                'sale_confirmed' => 1,
                'revision'       => ((int) $o['revision']) + 1,
                'updated_by'     => $actorId,
                'updated_at'     => $now,
            ]);
            $this->db->table('artwork_reservations')->where(['order_id' => $orderId, 'status' => 'Active'])
                ->update(['status' => 'ConvertedToSold', 'updated_by' => $actorId, 'updated_at' => $now]);
            $items = $this->db->table('order_items')->where('order_id', $orderId)->get()->getResultArray();
            foreach ($items as $it) {
                if (! empty($it['artwork_id'])) {
                    $this->db->table('artworks')->where('id', (int) $it['artwork_id'])->update(['status' => 'sold', 'updated_by' => $actorId, 'updated_at' => $now]);
                }
            }
            $this->logStatusHistory($orderId, 'order_status', (string) $o['order_status'], 'Confirmed', 'Sale confirmed', $actorId, $now);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'orders', 'entity_id' => (string) $o['order_code'], 'action' => 'confirm_sale',
            ]);
        });
    }

    public function markCompleted(int $orderId, int $actorId): void
    {
        $this->assertGrantReady();
        $this->runTx(function () use ($orderId, $actorId): void {
            $o = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (! $o || $o['order_status'] === 'Cancelled') {
                throw new \RuntimeException('Order not found or cancelled.');
            }
            $now = AuditService::utcNow();
            $this->db->table('orders')->where('id', $orderId)->update([
                'order_status'       => 'Completed',
                'fulfillment_status' => 'Delivered',
                'revision'           => ((int) $o['revision']) + 1,
                'updated_by'         => $actorId,
                'updated_at'         => $now,
            ]);
            $this->logStatusHistory($orderId, 'order_status', (string) $o['order_status'], 'Completed', 'Order completed', $actorId, $now);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'orders', 'entity_id' => (string) $o['order_code'], 'action' => 'complete',
            ]);
        });
    }

    public function cancelOrder(int $orderId, string $reason, int $actorId): void
    {
        $this->assertGrantReady();
        $this->runTx(function () use ($orderId, $reason, $actorId): void {
            $o = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (! $o) {
                throw new \RuntimeException('Order not found.');
            }
            $now = AuditService::utcNow();
            $this->db->table('orders')->where('id', $orderId)->update([
                'order_status' => 'Cancelled',
                'revision'     => ((int) $o['revision']) + 1,
                'updated_by'   => $actorId,
                'updated_at'   => $now,
            ]);
            $this->db->table('artwork_reservations')->where(['order_id' => $orderId, 'status' => 'Active'])
                ->update(['status' => 'Released', 'updated_by' => $actorId, 'updated_at' => $now]);
            $this->logStatusHistory($orderId, 'order_status', (string) $o['order_status'], 'Cancelled', trim($reason) ?: 'Cancelled', $actorId, $now);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'orders', 'entity_id' => (string) $o['order_code'], 'action' => 'cancel',
                'new_values' => ['reason' => trim($reason)],
            ]);
        });
    }

    public function updateFulfillment(int $orderId, string $status, string $trackingRef, int $actorId): void
    {
        $this->assertGrantReady();
        if (! in_array($status, self::FULFILLMENT_STATES, true)) {
            throw new \InvalidArgumentException('Invalid fulfillment status.');
        }
        $this->runTx(function () use ($orderId, $status, $trackingRef, $actorId): void {
            $o = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (! $o) {
                throw new \RuntimeException('Order not found.');
            }
            $now = AuditService::utcNow();
            $this->db->table('orders')->where('id', $orderId)->update([
                'fulfillment_status' => $status,
                'tracking_ref'       => trim($trackingRef) ?: null,
                'revision'           => ((int) $o['revision']) + 1,
                'updated_by'         => $actorId,
                'updated_at'         => $now,
            ]);
            $this->logStatusHistory($orderId, 'fulfillment_status', (string) $o['fulfillment_status'], $status, trim($trackingRef), $actorId, $now);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'orders', 'entity_id' => (string) $o['order_code'], 'action' => 'fulfillment_update',
                'new_values' => ['fulfillment_status' => $status, 'tracking_ref' => trim($trackingRef)],
            ]);
        });
    }

    public function recordPaymentEntry(int $orderId, string $type, string $method, int $amountCents, string $referenceNo, string $paymentDate, string $notes, int $actorId): string
    {
        $this->assertGrantReady();
        if (! in_array($type, ['Payment', 'Refund'], true)) {
            throw new \InvalidArgumentException('Invalid ledger record type.');
        }
        if ($amountCents <= 0) {
            throw new \InvalidArgumentException('Amount (USD) must be greater than zero.');
        }
        $referenceNo = trim($referenceNo);
        if ($referenceNo === '') {
            throw new \InvalidArgumentException('Payment/refund reference number is required.');
        }
        $paymentDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($paymentDate)) ? trim($paymentDate) : gmdate('Y-m-d');
        $payCode = ($type === 'Payment' ? 'PAY-' : 'REF-') . strtoupper(bin2hex(random_bytes(4)));

        $this->runTx(function () use ($orderId, $type, $method, $amountCents, $referenceNo, $paymentDate, $notes, $actorId, $payCode): void {
            $o = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (! $o) {
                throw new \RuntimeException('Order not found.');
            }
            $now = AuditService::utcNow();
            $this->db->table('payment_records')->insert([
                'payment_code'        => $payCode,
                'order_id'            => $orderId,
                'record_type'         => $type,
                'payment_method'      => trim($method) ?: 'Bank Transfer',
                'currency'            => 'USD',
                'amount_cents'        => $amountCents,
                'reference_no'        => $referenceNo,
                'verification_status' => 'Recorded',
                'payment_date'        => $paymentDate,
                'notes'               => trim($notes) ?: null,
                'recorded_by'         => $actorId,
                'recorded_at'         => $now,
            ]);

            $paid = (int) $o['paid_cents'] + ($type === 'Payment' ? $amountCents : 0);
            $refunded = (int) $o['refunded_cents'] + ($type === 'Refund' ? $amountCents : 0);
            $net = $paid - $refunded;
            $total = (int) $o['total_cents'];
            $payStatus = $refunded > 0 && $net <= 0 ? 'Refunded' : ($net >= $total && $total > 0 ? 'Paid' : ($net > 0 ? 'Partial' : 'Unpaid'));

            $this->db->table('orders')->where('id', $orderId)->update([
                'paid_cents'     => $paid,
                'refunded_cents' => $refunded,
                'payment_status' => $payStatus,
                'revision'       => ((int) $o['revision']) + 1,
                'updated_by'     => $actorId,
                'updated_at'     => $now,
            ]);
            $this->logStatusHistory($orderId, 'payment_status', (string) $o['payment_status'], $payStatus, "{$type} {$payCode}", $actorId, $now);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'orders',
                'entity_type' => 'payment_records', 'entity_id' => $payCode,
                'action' => strtolower($type), 'new_values' => ['order_code' => $o['order_code'], 'amount_cents' => $amountCents, 'ref' => $referenceNo],
            ]);
        });
        return $payCode;
    }

    private function logStatusHistory(int $orderId, string $field, ?string $old, string $new, string $note, int $actorId, string $now): void
    {
        $this->db->table('order_status_history')->insert([
            'order_id'   => $orderId,
            'field_name' => $field,
            'old_status' => $old,
            'new_status' => $new,
            'note'       => trim($note) !== '' ? substr(trim($note), 0, 255) : null,
            'changed_by' => $actorId,
            'changed_at' => $now,
        ]);
    }

    private function runTx(callable $fn): void
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start order transaction.');
        }
        try {
            $fn();
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Order transaction failed and was rolled back.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    private function assertGrantReady(): void
    {
        if (! $this->isRuntimeGrantReady()) {
            throw new \RuntimeException('GRANT_REQUIRED: Run docs/work-logs/owner-phase05c-orders-grants.sql to enable live Orders/Payments writes.');
        }
    }

    /**
     * @return array<string, int>
     */
    private function emptyMetrics(): array
    {
        return [
            'totalEnquiries'           => 0,
            'newEnquiries'             => 0,
            'activeOrders'             => 0,
            'reservedArtworks'         => 0,
            'confirmedSalesCents'      => 0,
            'outstandingBalancesCents' => 0,
            'netRecordedPaymentsCents' => 0,
        ];
    }
}

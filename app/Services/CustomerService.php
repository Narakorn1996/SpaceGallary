<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;

/**
 * Customer Master & PDPA Consent Service (Phase 05C / P1 — Batch C #10).
 */
class CustomerService
{
    private ConnectionInterface $db;
    private AuditService $audit;

    private const ALLOWED_TYPES = ['Individual', 'Organization', 'Unknown'];
    private const ALLOWED_STATUSES = ['Active', 'Provisional', 'Archived', 'Merged'];
    private const ALLOWED_CONSENTS = ['Granted', 'Not Given', 'Withdrawn', 'Legacy / Unverified'];

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->audit = new AuditService();
    }

    /**
     * Check runtime table privileges via information_schema so missing grants never poison transactions.
     */
    public function isRuntimeGrantReady(): bool
    {
        try {
            $dbName = $this->db->getDatabase();
            $row = $this->db->query(
                "SELECT COUNT(*) AS c FROM information_schema.TABLE_PRIVILEGES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'customers' AND PRIVILEGE_TYPE = 'SELECT'",
                [$dbName]
            )->getRowArray();
            return ((int) ($row['c'] ?? 0)) > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listCustomers(string $search = '', string $classification = '', string $status = '', string $consent = '', string $sort = 'updated_desc'): array
    {
        if (! $this->isRuntimeGrantReady()) {
            return [];
        }

        $b = $this->db->table('customers');
        $search = trim($search);
        if ($search !== '') {
            $b->groupStart()
                ->like('customer_code', $search)
                ->orLike('display_name', $search)
                ->orLike('first_name', $search)
                ->orLike('last_name', $search)
                ->orLike('email', $search)
                ->orLike('phone', $search)
            ->groupEnd();
        }
        if ($status !== '' && in_array($status, self::ALLOWED_STATUSES, true)) {
            $b->where('status', $status);
        }
        if ($consent !== '' && in_array($consent, self::ALLOWED_CONSENTS, true)) {
            $b->where('marketing_consent_status', $consent);
        }
        if ($classification !== '') {
            $b->like('manual_tags_json', '"' . $classification . '"');
        }

        match ($sort) {
            'name_asc'    => $b->orderBy('display_name', 'ASC')->orderBy('id', 'ASC'),
            'orders_desc' => $b->orderBy('last_activity_at', 'DESC')->orderBy('id', 'DESC'),
            default       => $b->orderBy('COALESCE(updated_at, created_at)', 'DESC', false)->orderBy('id', 'DESC'),
        };

        $rows = $b->get()->getResultArray();
        foreach ($rows as &$r) {
            $tags = json_decode((string) ($r['manual_tags_json'] ?? '[]'), true);
            $r['manual_tags'] = is_array($tags) ? array_values($tags) : [];
        }
        unset($r);
        return $rows;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getProfile(int $id): ?array
    {
        if (! $this->isRuntimeGrantReady()) {
            return null;
        }
        $cust = $this->db->table('customers')->where('id', $id)->get()->getRowArray();
        if (! $cust) {
            return null;
        }
        $tags = json_decode((string) ($cust['manual_tags_json'] ?? '[]'), true);
        $cust['manual_tags'] = is_array($tags) ? array_values($tags) : [];

        return [
            'customer'     => $cust,
            'aliases'      => $this->db->table('customer_aliases')->where('customer_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
            'identifiers'  => $this->db->table('customer_contact_identifiers')->where('customer_id', $id)->orderBy('is_primary', 'DESC')->get()->getResultArray(),
            'notes'        => $this->db->table('customer_notes')->where('customer_id', $id)->orderBy('created_at', 'DESC')->get()->getResultArray(),
            'subscriptions'=> $this->db->table('newsletter_subscriptions')->where('customer_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
            'consentEvents'=> $this->db->table('consent_events')->where('customer_id', $id)->orderBy('recorded_at', 'DESC')->get()->getResultArray(),
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function saveCustomer(array $input, int $actorId): array
    {
        $this->assertGrantReady();
        $id = (int) ($input['id'] ?? 0);
        $expectedRev = isset($input['revision']) && $input['revision'] !== '' ? (int) $input['revision'] : null;

        $type = (string) ($input['customer_type'] ?? 'Individual');
        if (! in_array($type, self::ALLOWED_TYPES, true)) {
            $type = 'Individual';
        }
        $email = trim((string) ($input['email'] ?? ''));
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('Invalid email format.');
        }
        $phone = trim((string) ($input['phone'] ?? ''));
        $emailNorm = $email !== '' ? strtolower($email) : null;
        $phoneNorm = $phone !== '' ? preg_replace('/\D+/', '', $phone) : null;

        $tags = [];
        if (! empty($input['tag_vip'])) {
            $tags[] = 'VIP';
        }
        if (! empty($input['tag_collector'])) {
            $tags[] = 'Collector';
        }

        $displayName = trim((string) ($input['display_name'] ?? ''));
        $firstName = trim((string) ($input['first_name'] ?? ''));
        $lastName = trim((string) ($input['last_name'] ?? ''));
        if ($displayName === '' && ($firstName !== '' || $lastName !== '')) {
            $displayName = trim($firstName . ' ' . $lastName);
        }

        $now = AuditService::utcNow();
        $fields = [
            'display_name'      => $displayName !== '' ? $displayName : null,
            'customer_type'     => $type,
            'first_name'        => $firstName !== '' ? $firstName : null,
            'last_name'         => $lastName !== '' ? $lastName : null,
            'email'             => $email !== '' ? $email : null,
            'email_normalized'  => $emailNorm,
            'phone'             => $phone !== '' ? $phone : null,
            'phone_normalized'  => ($phoneNorm !== null && $phoneNorm !== '') ? $phoneNorm : null,
            'country'           => trim((string) ($input['country'] ?? '')) ?: null,
            'city'              => trim((string) ($input['city'] ?? '')) ?: null,
            'preferred_channel' => trim((string) ($input['preferred_channel'] ?? '')) ?: null,
            'manual_tags_json'  => json_encode($tags, JSON_UNESCAPED_UNICODE),
        ];

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start customer transaction.');
        }

        try {
            if ($id > 0) {
                $existing = $this->db->query('SELECT * FROM customers WHERE id = ? FOR UPDATE', [$id])->getRowArray();
                if (! $existing) {
                    throw new \RuntimeException('Customer not found.');
                }
                if ($expectedRev !== null && (int) $existing['revision'] !== $expectedRev) {
                    throw new \RuntimeException('CONFLICT: Customer was modified by another session. Reload before saving.');
                }
                $fields['revision'] = ((int) $existing['revision']) + 1;
                $fields['last_activity_at'] = $now;
                $fields['updated_by'] = $actorId;
                $fields['updated_at'] = $now;
                $this->db->table('customers')->where('id', $id)->update($fields);
                $code = (string) $existing['customer_code'];
                $action = 'update';
                $oldVals = $existing;
            } else {
                $code = 'CUS-' . strtoupper(bin2hex(random_bytes(4)));
                $fields['customer_code'] = $code;
                $fields['status'] = ($fields['display_name'] === null && $emailNorm === null && $fields['phone_normalized'] === null) ? 'Provisional' : 'Active';
                $fields['marketing_consent_status'] = 'Not Given';
                $fields['last_activity_at'] = $now;
                $fields['revision'] = 1;
                $fields['created_by'] = $actorId;
                $fields['created_at'] = $now;
                $this->db->table('customers')->insert($fields);
                $id = (int) $this->db->insertID();
                $action = 'create';
                $oldVals = null;
            }

            if ($emailNorm !== null) {
                $this->upsertIdentifier($id, 'email', $email, $emailNorm, 1, $actorId, $now);
            }
            if (! empty($fields['phone_normalized'])) {
                $this->upsertIdentifier($id, 'phone', $phone, (string) $fields['phone_normalized'], 1, $actorId, $now);
            }

            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'customers',
                'entity_type' => 'customers',
                'entity_id'   => $code,
                'action'      => $action,
                'old_values'  => $oldVals,
                'new_values'  => $fields,
            ]);

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit customer save.');
            }

            return $this->getProfile($id)['customer'];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function archiveCustomer(int $id, int $actorId): void
    {
        $this->assertGrantReady();
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start archive tx.');
        }
        try {
            $existing = $this->db->query('SELECT * FROM customers WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $existing) {
                throw new \RuntimeException('Customer not found.');
            }
            $now = AuditService::utcNow();
            $this->db->table('customers')->where('id', $id)->update([
                'status'     => 'Archived',
                'revision'   => ((int) $existing['revision']) + 1,
                'updated_by' => $actorId,
                'updated_at' => $now,
            ]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'customers',
                'entity_type' => 'customers', 'entity_id' => (string) $existing['customer_code'],
                'action' => 'archive', 'old_values' => ['status' => $existing['status']], 'new_values' => ['status' => 'Archived'],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to archive customer.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function addNote(int $customerId, string $body, int $actorId): array
    {
        $this->assertGrantReady();
        $body = trim($body);
        if ($body === '') {
            throw new \InvalidArgumentException('Note content is required.');
        }
        $now = AuditService::utcNow();
        $code = 'NOTE-' . strtoupper(bin2hex(random_bytes(4)));
        $row = [
            'customer_id' => $customerId,
            'note_code'   => $code,
            'note_type'   => 'note',
            'note_body'   => $body,
            'created_by'  => $actorId,
            'created_at'  => $now,
        ];
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start note tx.');
        }
        try {
            $this->db->table('customer_notes')->insert($row);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'customers',
                'entity_type' => 'customer_notes', 'entity_id' => $code, 'action' => 'create', 'new_values' => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to save note.');
            }
            return $row;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Detect candidate duplicate pairs by normalized email or phone.
     *
     * @return array{pairs: list<array<string, mixed>>, history: list<array<string, mixed>>}
     */
    public function getDuplicatesAndHistory(): array
    {
        if (! $this->isRuntimeGrantReady()) {
            return ['pairs' => [], 'history' => []];
        }

        $active = $this->db->table('customers')
            ->whereIn('status', ['Active', 'Provisional'])
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $pairs = [];
        $seen = [];
        $count = count($active);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $a = $active[$i];
                $b = $active[$j];
                $reasons = [];
                if (! empty($a['email_normalized']) && $a['email_normalized'] === ($b['email_normalized'] ?? null)) {
                    $reasons[] = 'Same email';
                }
                if (! empty($a['phone_normalized']) && $a['phone_normalized'] === ($b['phone_normalized'] ?? null)) {
                    $reasons[] = 'Same phone';
                }
                if ($reasons !== []) {
                    $key = $a['id'] . ':' . $b['id'];
                    if (! isset($seen[$key])) {
                        $seen[$key] = true;
                        $pairs[] = [
                            'source'  => $a,
                            'target'  => $b,
                            'reasons' => $reasons,
                        ];
                    }
                }
            }
        }

        $history = $this->db->table('customer_merge_history m')
            ->select('m.*, cs.customer_code AS source_code, ct.customer_code AS target_code')
            ->join('customers cs', 'cs.id = m.source_customer_id', 'left')
            ->join('customers ct', 'ct.id = m.target_customer_id', 'left')
            ->orderBy('m.merged_at', 'DESC')
            ->get()
            ->getResultArray();

        return ['pairs' => $pairs, 'history' => $history];
    }

    /**
     * Transactional duplicate customer merge with append-only customer_merge_history & audit_logs.
     *
     * @return array<string, mixed>
     */
    public function mergeCustomers(int $sourceId, int $targetId, string $reason, string $consentResolution, int $actorId): array
    {
        $this->assertGrantReady();
        if ($sourceId <= 0 || $targetId <= 0 || $sourceId === $targetId) {
            throw new \InvalidArgumentException('Source and target customers must be distinct valid records.');
        }
        $reason = trim($reason) !== '' ? trim($reason) : 'Duplicate record merge';
        $consentRes = in_array($consentResolution, ['keep_target', 'prefer_withdrawn', 'use_source'], true) ? $consentResolution : 'prefer_withdrawn';

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start merge transaction.');
        }
        try {
            $firstId = min($sourceId, $targetId);
            $secondId = max($sourceId, $targetId);
            $locked1 = $this->db->query('SELECT * FROM customers WHERE id = ? FOR UPDATE', [$firstId])->getRowArray();
            $locked2 = $this->db->query('SELECT * FROM customers WHERE id = ? FOR UPDATE', [$secondId])->getRowArray();
            $source = $firstId === $sourceId ? $locked1 : $locked2;
            $target = $firstId === $targetId ? $locked1 : $locked2;

            if (! $source || ! $target) {
                throw new \RuntimeException('Source or target customer not found.');
            }
            if ($source['status'] === 'Merged') {
                throw new \RuntimeException('Source customer is already merged.');
            }

            $now = AuditService::utcNow();
            $mergeCode = 'MRG-' . strtoupper(bin2hex(random_bytes(4)));

            // Move related records to target
            $this->db->table('customer_aliases')->where('customer_id', $sourceId)->update(['customer_id' => $targetId, 'updated_by' => $actorId, 'updated_at' => $now]);
            $this->db->table('customer_notes')->where('customer_id', $sourceId)->update(['customer_id' => $targetId, 'updated_by' => $actorId, 'updated_at' => $now]);
            $this->db->table('newsletter_subscriptions')->where('customer_id', $sourceId)->update(['customer_id' => $targetId, 'updated_by' => $actorId, 'updated_at' => $now]);
            $this->db->table('consent_events')->where('customer_id', $sourceId)->update(['customer_id' => $targetId]);

            // Record source code/name as alias on target
            $this->db->table('customer_aliases')->insert([
                'customer_id'   => $targetId,
                'alias_type'    => 'legacy_id',
                'alias_value'   => (string) $source['customer_code'],
                'source_system' => 'merge',
                'created_by'    => $actorId,
                'created_at'    => $now,
            ]);

            // Consent resolution
            $newConsent = (string) $target['marketing_consent_status'];
            if ($consentRes === 'use_source') {
                $newConsent = (string) $source['marketing_consent_status'];
            } elseif ($consentRes === 'prefer_withdrawn' && ($source['marketing_consent_status'] === 'Withdrawn' || $target['marketing_consent_status'] === 'Withdrawn')) {
                $newConsent = 'Withdrawn';
            }

            $this->db->table('customers')->where('id', $targetId)->update([
                'marketing_consent_status' => $newConsent,
                'revision'                 => ((int) $target['revision']) + 1,
                'last_activity_at'         => $now,
                'updated_by'               => $actorId,
                'updated_at'               => $now,
            ]);
            $this->db->table('customers')->where('id', $sourceId)->update([
                'status'                  => 'Merged',
                'merged_into_customer_id' => $targetId,
                'revision'                => ((int) $source['revision']) + 1,
                'updated_by'              => $actorId,
                'updated_at'              => $now,
            ]);

            $mergeRow = [
                'merge_code'         => $mergeCode,
                'source_customer_id' => $sourceId,
                'target_customer_id' => $targetId,
                'reason'             => $reason,
                'consent_resolution' => $consentRes,
                'snapshot_json'      => json_encode(['source' => $source, 'target' => $target], JSON_UNESCAPED_UNICODE),
                'merged_by'          => $actorId,
                'merged_at'          => $now,
            ];
            $this->db->table('customer_merge_history')->insert($mergeRow);

            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'customers',
                'entity_type' => 'customer_merge_history', 'entity_id' => $mergeCode,
                'action' => 'merge', 'new_values' => ['source_id' => $sourceId, 'target_id' => $targetId, 'reason' => $reason, 'consent' => $newConsent],
            ]);

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit customer merge.');
            }
            return ['merge_code' => $mergeCode, 'consent_status' => $newConsent];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listSubscribers(string $consentFilter = ''): array
    {
        if (! $this->isRuntimeGrantReady()) {
            return [];
        }
        $b = $this->db->table('newsletter_subscriptions ns')
            ->select('ns.*, c.customer_code')
            ->join('customers c', 'c.id = ns.customer_id', 'left');
        if ($consentFilter !== '' && in_array($consentFilter, self::ALLOWED_CONSENTS, true)) {
            $b->where('ns.consent_status', $consentFilter);
        }
        return $b->orderBy('ns.id', 'DESC')->get()->getResultArray();
    }

    /**
     * Record a PDPA consent event and update subscription/customer status transactionally.
     *
     * @return array<string, mixed>
     */
    public function recordConsent(int $customerId, string $email, string $consentStatus, string $source, string $note, int $actorId): array
    {
        $this->assertGrantReady();
        if (! in_array($consentStatus, self::ALLOWED_CONSENTS, true)) {
            throw new \InvalidArgumentException('Invalid consent status.');
        }
        $email = trim($email);
        $emailNorm = $email !== '' ? strtolower($email) : '';
        if ($emailNorm === '' && $customerId <= 0) {
            throw new \InvalidArgumentException('Customer ID or email is required.');
        }

        $now = AuditService::utcNow();
        $eventCode = 'CNS-' . strtoupper(bin2hex(random_bytes(4)));

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start consent transaction.');
        }
        try {
            $subId = null;
            if ($emailNorm !== '') {
                $sub = $this->db->table('newsletter_subscriptions')->where('email_normalized', $emailNorm)->get()->getRowArray();
                $subStatus = $consentStatus === 'Granted' ? 'Subscribed' : ($consentStatus === 'Withdrawn' ? 'Unsubscribed' : 'Pending');
                if ($sub) {
                    $subId = (int) $sub['id'];
                    $this->db->table('newsletter_subscriptions')->where('id', $subId)->update([
                        'customer_id'         => $customerId > 0 ? $customerId : ($sub['customer_id'] ?? null),
                        'subscription_status' => $subStatus,
                        'consent_status'      => $consentStatus,
                        'consent_source'      => trim($source) ?: 'back_office',
                        'unsubscribed_at'     => $consentStatus === 'Withdrawn' ? $now : null,
                        'updated_by'          => $actorId,
                        'updated_at'          => $now,
                    ]);
                } else {
                    $this->db->table('newsletter_subscriptions')->insert([
                        'customer_id'         => $customerId > 0 ? $customerId : null,
                        'email'               => $email,
                        'email_normalized'    => $emailNorm,
                        'subscription_status' => $subStatus,
                        'consent_status'      => $consentStatus,
                        'consent_source'      => trim($source) ?: 'back_office',
                        'subscribed_at'       => $consentStatus === 'Granted' ? $now : null,
                        'unsubscribed_at'     => $consentStatus === 'Withdrawn' ? $now : null,
                        'created_by'          => $actorId,
                        'created_at'          => $now,
                    ]);
                    $subId = (int) $this->db->insertID();
                }
            }

            if ($customerId > 0) {
                $this->db->table('customers')->where('id', $customerId)->update([
                    'marketing_consent_status' => $consentStatus,
                    'updated_by'               => $actorId,
                    'updated_at'               => $now,
                ]);
            }

            $eventRow = [
                'event_code'      => $eventCode,
                'customer_id'     => $customerId > 0 ? $customerId : null,
                'subscription_id' => $subId,
                'channel'         => 'newsletter',
                'consent_status'  => $consentStatus,
                'consent_source'  => trim($source) ?: 'back_office',
                'policy_version'  => 'PDPA-v1',
                'evidence_note'   => trim($note) ?: null,
                'recorded_by'     => $actorId,
                'recorded_at'     => $now,
            ];
            $this->db->table('consent_events')->insert($eventRow);

            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'customers',
                'entity_type' => 'consent_events', 'entity_id' => $eventCode,
                'action' => 'consent_update', 'new_values' => $eventRow,
            ]);

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit consent event.');
            }
            return $eventRow;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    private function upsertIdentifier(int $customerId, string $type, string $raw, string $norm, int $isPrimary, int $actorId, string $now): void
    {
        $exists = $this->db->table('customer_contact_identifiers')
            ->where(['customer_id' => $customerId, 'identifier_type' => $type, 'normalized_value' => $norm])
            ->countAllResults();
        if ($exists === 0) {
            $this->db->table('customer_contact_identifiers')->insert([
                'customer_id'      => $customerId,
                'identifier_type'  => $type,
                'raw_value'        => $raw,
                'normalized_value' => $norm,
                'is_primary'       => $isPrimary,
                'is_verified'      => 0,
                'created_by'       => $actorId,
                'created_at'       => $now,
            ]);
        }
    }

    private function assertGrantReady(): void
    {
        if (! $this->isRuntimeGrantReady()) {
            throw new \RuntimeException('GRANT_REQUIRED: Run docs/work-logs/owner-phase05c-customer-grants.sql to enable live Customer Master writes.');
        }
    }
}

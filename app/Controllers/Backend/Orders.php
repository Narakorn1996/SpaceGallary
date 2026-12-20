<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\OrderService;
use App\Services\RbacService;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Orders, Enquiries & Manual Payment Records Controller (Phase 05C / P1 — Batch C #11).
 */
class Orders extends BaseController
{
    public function index(): string|ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(false, 'read')) {
            return $denied;
        }
        return view('backend/orders/index', [
            'page'       => 'manage-orders',
            'grantReady' => (new OrderService())->isRuntimeGrantReady(),
        ]);
    }

    public function state(): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'read')) {
            return $denied;
        }
        return $this->jsonOk((new OrderService())->getState());
    }

    public function saveQuote(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            $cents = (int) round(((float) $this->request->getPost('amount_usd')) * 100);
            (new OrderService())->saveQuote($id, $cents, (string) $this->request->getPost('notes'), (int) session('admin_user_id'));
            return $this->jsonOk(['quoted' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('QUOTE_FAILED', $e->getMessage(), 422);
        }
    }

    public function logContact(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            (new OrderService())->logContact($id, (string) $this->request->getPost('note'), (int) session('admin_user_id'));
            return $this->jsonOk(['logged' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('CONTACT_FAILED', $e->getMessage(), 422);
        }
    }

    public function convertToOrder(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            $orderCode = (new OrderService())->convertToOrder($id, (int) session('admin_user_id'));
            return $this->jsonOk(['order_code' => $orderCode]);
        } catch (\Throwable $e) {
            return $this->jsonError('CONVERT_FAILED', $e->getMessage(), 422);
        }
    }

    public function closeEnquiry(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            (new OrderService())->closeEnquiry($id, (string) $this->request->getPost('note'), (int) session('admin_user_id'));
            return $this->jsonOk(['closed' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('CLOSE_FAILED', $e->getMessage(), 422);
        }
    }

    public function reserveArtworks(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            $cnt = (new OrderService())->reserveArtworks($id, (int) session('admin_user_id'));
            return $this->jsonOk(['reserved_count' => $cnt]);
        } catch (\Throwable $e) {
            return $this->jsonError('RESERVE_FAILED', $e->getMessage(), 422);
        }
    }

    public function confirmSale(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            (new OrderService())->confirmSale($id, (int) session('admin_user_id'));
            return $this->jsonOk(['confirmed' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('CONFIRM_FAILED', $e->getMessage(), 422);
        }
    }

    public function markCompleted(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            (new OrderService())->markCompleted($id, (int) session('admin_user_id'));
            return $this->jsonOk(['completed' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('COMPLETE_FAILED', $e->getMessage(), 422);
        }
    }

    public function cancelOrder(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            (new OrderService())->cancelOrder($id, (string) $this->request->getPost('reason'), (int) session('admin_user_id'));
            return $this->jsonOk(['cancelled' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('CANCEL_FAILED', $e->getMessage(), 422);
        }
    }

    public function updateFulfillment(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            (new OrderService())->updateFulfillment(
                $id,
                (string) $this->request->getPost('fulfillment_status'),
                (string) $this->request->getPost('tracking_ref'),
                (int) session('admin_user_id')
            );
            return $this->jsonOk(['updated' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('FULFILLMENT_FAILED', $e->getMessage(), 422);
        }
    }

    public function recordPayment(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            $cents = (int) round(((float) $this->request->getPost('amount_usd')) * 100);
            $code = (new OrderService())->recordPaymentEntry(
                $id,
                'Payment',
                (string) $this->request->getPost('payment_method'),
                $cents,
                (string) $this->request->getPost('reference_no'),
                (string) $this->request->getPost('payment_date'),
                (string) $this->request->getPost('notes'),
                (int) session('admin_user_id')
            );
            return $this->jsonOk(['payment_code' => $code]);
        } catch (\Throwable $e) {
            return $this->jsonError('PAYMENT_FAILED', $e->getMessage(), 422);
        }
    }

    public function recordRefund(int $id): ResponseInterface
    {
        if ($denied = $this->requireOrderAccess(true, 'write')) {
            return $denied;
        }
        try {
            $cents = (int) round(((float) $this->request->getPost('amount_usd')) * 100);
            $code = (new OrderService())->recordPaymentEntry(
                $id,
                'Refund',
                (string) $this->request->getPost('payment_method'),
                $cents,
                (string) $this->request->getPost('reference_no'),
                (string) $this->request->getPost('payment_date'),
                (string) $this->request->getPost('notes'),
                (int) session('admin_user_id')
            );
            return $this->jsonOk(['payment_code' => $code]);
        } catch (\Throwable $e) {
            return $this->jsonError('REFUND_FAILED', $e->getMessage(), 422);
        }
    }

    private function requireOrderAccess(bool $json, string $action): ?ResponseInterface
    {
        $userId = (int) session('admin_user_id');
        $allowed = false;
        if (session('admin') === true && $userId > 0) {
            try {
                $db = \Config\Database::connect();
                $user = $db->table('users')->select('id, actor_type, is_active')->where('id', $userId)->get()->getRowArray();
                if ($user && ($user['actor_type'] ?? '') === 'admin_user' && (int) ($user['is_active'] ?? 0) === 1) {
                    $access = (new RbacService($db))->getUserAccess($userId);
                    $allowed = in_array('super_admin', $access['roles'], true)
                        || in_array('orders.' . $action, $access['permissions'], true);
                }
            } catch (\Throwable $e) {
                $allowed = false;
            }
        }
        if ($allowed) {
            return null;
        }
        if ($json) {
            return $this->jsonError('FORBIDDEN', 'Insufficient permissions for Orders Management.', 403);
        }
        return service('response')->setStatusCode(403)->setBody('403 Forbidden — Insufficient permissions');
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function jsonOk(array $payload): ResponseInterface
    {
        return $this->response->setJSON([
            'ok'        => true,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ] + $payload);
    }

    private function jsonError(string $code, string $message, int $status): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'ok'        => false,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
            'error'     => ['code' => $code, 'message' => $message],
        ]);
    }
}

<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\CustomerService;
use App\Services\RbacService;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Customer Management Controller (Phase 05C / P1 — Batch C #10).
 * Protected by active admin_user RBAC (super_admin or customers.* permissions) + CSRF.
 */
class Customers extends BaseController
{
    public function index(): string|ResponseInterface
    {
        $denied = $this->requireCustomerAccess(false, 'read');
        if ($denied !== null) {
            return $denied;
        }

        $svc = new CustomerService();
        return view('backend/customers/index', [
            'page'       => 'manage-customers',
            'grantReady' => $svc->isRuntimeGrantReady(),
        ]);
    }

    public function listData(): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'read');
        if ($denied !== null) {
            return $denied;
        }

        $svc = new CustomerService();
        $rows = $svc->listCustomers(
            (string) $this->request->getPost('search'),
            (string) $this->request->getPost('classification'),
            (string) $this->request->getPost('status'),
            (string) $this->request->getPost('consent'),
            (string) ($this->request->getPost('sort') ?: 'updated_desc')
        );
        return $this->jsonOk(['customers' => $rows, 'grantReady' => $svc->isRuntimeGrantReady()]);
    }

    public function profile(int $id): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'read');
        if ($denied !== null) {
            return $denied;
        }

        $prof = (new CustomerService())->getProfile($id);
        if (! $prof) {
            return $this->jsonError('NOT_FOUND', 'Customer profile not found.', 404);
        }
        return $this->jsonOk(['profile' => $prof]);
    }

    public function save(): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'write');
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            $customer = (new CustomerService())->saveCustomer((array) $this->request->getPost(), $actorId);
            return $this->jsonOk(['customer' => $customer]);
        } catch (\Throwable $e) {
            return $this->jsonError('SAVE_FAILED', $e->getMessage(), 422);
        }
    }

    public function archive(int $id): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'write');
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            (new CustomerService())->archiveCustomer($id, $actorId);
            return $this->jsonOk(['archived' => true]);
        } catch (\Throwable $e) {
            return $this->jsonError('ARCHIVE_FAILED', $e->getMessage(), 422);
        }
    }

    public function addNote(int $id): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'write');
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            $note = (new CustomerService())->addNote($id, (string) $this->request->getPost('note_body'), $actorId);
            return $this->jsonOk(['note' => $note]);
        } catch (\Throwable $e) {
            return $this->jsonError('NOTE_FAILED', $e->getMessage(), 422);
        }
    }

    public function duplicates(): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'read');
        if ($denied !== null) {
            return $denied;
        }

        return $this->jsonOk((new CustomerService())->getDuplicatesAndHistory());
    }

    public function merge(): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'write');
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            $res = (new CustomerService())->mergeCustomers(
                (int) $this->request->getPost('source_customer_id'),
                (int) $this->request->getPost('target_customer_id'),
                (string) $this->request->getPost('reason'),
                (string) ($this->request->getPost('consent_resolution') ?: 'prefer_withdrawn'),
                $actorId
            );
            return $this->jsonOk(['merge' => $res]);
        } catch (\Throwable $e) {
            return $this->jsonError('MERGE_FAILED', $e->getMessage(), 422);
        }
    }

    public function subscribers(): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'read');
        if ($denied !== null) {
            return $denied;
        }

        $rows = (new CustomerService())->listSubscribers((string) $this->request->getPost('consent'));
        return $this->jsonOk(['subscribers' => $rows]);
    }

    public function recordConsent(): ResponseInterface
    {
        $denied = $this->requireCustomerAccess(true, 'write');
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            $event = (new CustomerService())->recordConsent(
                (int) $this->request->getPost('customer_id'),
                (string) $this->request->getPost('email'),
                (string) $this->request->getPost('consent_status'),
                (string) ($this->request->getPost('consent_source') ?: 'back_office'),
                (string) $this->request->getPost('evidence_note'),
                $actorId
            );
            return $this->jsonOk(['event' => $event]);
        } catch (\Throwable $e) {
            return $this->jsonError('CONSENT_FAILED', $e->getMessage(), 422);
        }
    }

    private function requireCustomerAccess(bool $json, string $action): ?ResponseInterface
    {
        $userId = (int) session('admin_user_id');
        $allowed = false;

        if (session('admin') === true && $userId > 0) {
            try {
                $db = \Config\Database::connect();
                $user = $db->table('users')
                    ->select('id, actor_type, is_active')
                    ->where('id', $userId)
                    ->get()
                    ->getRowArray();
                if ($user && ($user['actor_type'] ?? '') === 'admin_user' && (int) ($user['is_active'] ?? 0) === 1) {
                    $access = (new RbacService($db))->getUserAccess($userId);
                    $allowed = in_array('super_admin', $access['roles'], true)
                        || in_array('customers.' . $action, $access['permissions'], true);
                }
            } catch (\Throwable $e) {
                $allowed = false;
            }
        }

        if ($allowed) {
            return null;
        }
        if ($json) {
            return $this->jsonError('FORBIDDEN', 'Insufficient permissions for Customer Management.', 403);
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

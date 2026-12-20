<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\DataPortabilityService;
use App\Services\RbacService;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Server-Side Data Portability Controller (Batch C #9).
 * Strictly guarded for active super_admin users only + CSRF protection.
 */
class DataPortability extends BaseController
{
    public function index(): string|ResponseInterface
    {
        $denied = $this->requireSuperAdmin(false);
        if ($denied !== null) {
            return $denied;
        }

        return view('backend/dataportability/index', [
            'page' => 'data-portability',
        ]);
    }

    public function export(): ResponseInterface
    {
        $denied = $this->requireSuperAdmin(true);
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            $mode = (string) ($this->request->getPost('export_mode') ?: 'client_uat');
            $rawCats = $this->request->getPost('categories');
            $categories = is_array($rawCats) ? $rawCats : ['catalog', 'journal', 'settings', 'media'];
            $settingsOnly = ((string) $this->request->getPost('settings_only')) === '1';

            $bundle = (new DataPortabilityService())->exportBundle($mode, $categories, $settingsOnly, $actorId);
            return $this->jsonOk(['bundle' => $bundle]);
        } catch (\Throwable $e) {
            return $this->jsonError('EXPORT_FAILED', $e->getMessage(), 422);
        }
    }

    public function validateBundle(): ResponseInterface
    {
        $denied = $this->requireSuperAdmin(true);
        if ($denied !== null) {
            return $denied;
        }

        try {
            $raw = $this->extractUploadedJson();
            $check = (new DataPortabilityService())->validateBundle($raw);
            return $this->jsonOk($check);
        } catch (\Throwable $e) {
            return $this->jsonError('VALIDATION_ERROR', $e->getMessage(), 422);
        }
    }

    public function importBundle(): ResponseInterface
    {
        $denied = $this->requireSuperAdmin(true);
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            $raw = $this->extractUploadedJson();
            $res = (new DataPortabilityService())->importBundle($raw, $actorId);
            return $this->jsonOk($res);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError('VALIDATION_FAILED', $e->getMessage(), 422);
        } catch (\Throwable $e) {
            return $this->jsonError('IMPORT_FAILED', $e->getMessage(), 500);
        }
    }

    public function mediaAudit(): ResponseInterface
    {
        $denied = $this->requireSuperAdmin(true);
        if ($denied !== null) {
            return $denied;
        }

        try {
            $actorId = (int) session('admin_user_id');
            $audit = (new DataPortabilityService())->runMediaAudit($actorId);
            return $this->jsonOk(['audit' => $audit]);
        } catch (\Throwable $e) {
            return $this->jsonError('AUDIT_FAILED', $e->getMessage(), 500);
        }
    }

    /**
     * Fail-closed RBAC guard: requires active admin_user with exact super_admin role.
     */
    private function requireSuperAdmin(bool $json): ?ResponseInterface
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
                    $allowed = in_array('super_admin', $access['roles'], true);
                }
            } catch (\Throwable $e) {
                $allowed = false;
            }
        }

        if ($allowed) {
            return null;
        }

        if ($json) {
            return $this->jsonError('FORBIDDEN', 'super_admin role required for Data Portability (data_portability.*).', 403);
        }

        return service('response')->setStatusCode(403)->setBody('403 Forbidden — super_admin role required.');
    }

    private function extractUploadedJson(): string
    {
        $file = $this->request->getFile('snapshot_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $maxBytes = 10 * 1024 * 1024;
            if ($file->getSize() > $maxBytes) {
                throw new \InvalidArgumentException('Snapshot file exceeds 10 MB limit.');
            }
            return (string) file_get_contents($file->getTempName());
        }

        $raw = (string) $this->request->getPost('snapshot_json');
        if (trim($raw) !== '') {
            if (strlen($raw) > 10 * 1024 * 1024) {
                throw new \InvalidArgumentException('Snapshot payload exceeds 10 MB limit.');
            }
            return $raw;
        }

        throw new \InvalidArgumentException('Please select a JSON snapshot bundle file.');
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

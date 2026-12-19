<?php

namespace App\Filters;

use App\Services\RbacService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $required = $arguments[0] ?? '';
        $userId = (int) session('admin_user_id');
        $allowed = false;

        if ($required !== '' && session('admin') === true && $userId > 0) {
            try {
                $rbac = new RbacService();
                $allowed = $rbac->hasPermission($userId, $required);
            } catch (\Throwable $e) {
                $allowed = false;
            }
        }

        if (! $allowed) {
            if ($request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json') || strtoupper($request->getMethod()) === 'POST') {
                return service('response')->setStatusCode(403)->setJSON([
                    'ok'    => false,
                    'error' => ['code' => 'FORBIDDEN', 'message' => 'Insufficient permissions'],
                ]);
            }

            return service('response')->setStatusCode(403)->setBody('403 Forbidden — Insufficient permissions');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

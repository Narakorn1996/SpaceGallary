<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = (int) session('admin_user_id');
        $isActiveAdmin = false;

        if (session('admin') === true && $userId > 0) {
            try {
                $db = \Config\Database::connect();
                $user = $db->table('users')
                    ->select('id, actor_type, is_active')
                    ->where('id', $userId)
                    ->get()
                    ->getRowArray();
                $isActiveAdmin = $user && ($user['actor_type'] ?? '') === 'admin_user' && (int) ($user['is_active'] ?? 0) === 1;
            } catch (\Throwable $e) {
                $isActiveAdmin = false;
            }
        }

        if (! $isActiveAdmin) {
            if (session('admin') === true) {
                session()->remove(['admin', 'admin_user_id', 'admin_actor_code', 'admin_display_name', 'admin_roles', 'admin_permissions']);
                session()->destroy();
            }
            if ($request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json')) {
                return service('response')->setStatusCode(401)->setJSON([
                    'ok'    => false,
                    'error' => ['code' => 'UNAUTHORIZED', 'message' => 'Authentication required'],
                ]);
            }

            return redirect()->to('backend/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->noCache();
    }
}

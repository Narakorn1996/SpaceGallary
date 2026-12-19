<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\AuthService;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string
    {
        return view('backend/auth/login');
    }

    public function authenticate(): RedirectResponse
    {
        $identifier = (string) $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (! service('throttler')->check('admin-' . sha1($this->request->getIPAddress()), 5, 60)
            || ! is_string($password) || $identifier === '' || $password === '') {
            return redirect()->to('backend/login')->with('error', 'เข้าสู่ระบบไม่สำเร็จ กรุณาตรวจสอบข้อมูลหรือลองใหม่ภายหลัง');
        }

        $auth = new AuthService();
        $result = $auth->authenticate($identifier, $password);
        if (! $result['ok']) {
            return redirect()->to('backend/login')->with('error', 'เข้าสู่ระบบไม่สำเร็จ กรุณาตรวจสอบข้อมูลหรือลองใหม่ภายหลัง');
        }

        $user = $result['user'];
        session()->regenerate(true);
        session()->set([
            'admin'              => true,
            'admin_user_id'      => $user['id'],
            'admin_actor_code'   => $user['actor_code'],
            'admin_display_name' => $user['display_name'],
            'admin_roles'        => $user['roles'],
            'admin_permissions'  => $user['permissions'],
        ]);

        return redirect()->to(site_url('backend'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('backend/login');
    }
}

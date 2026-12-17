<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string
    {
        return view('login');
    }

    public function dashboard(): RedirectResponse
    {
        return redirect()->to('backend/dashboard.html');
    }

    public function authenticate(): RedirectResponse
    {
        $user = (string) env('SPACE_ADMIN_USER', '');
        $hash = (string) env('SPACE_ADMIN_HASH', '');
        $password = $this->request->getPost('password');
        if (! service('throttler')->check('admin-' . sha1($this->request->getIPAddress()), 5, 60)
            || $user === '' || $hash === '' || ! is_string($password)
            || ! password_verify($password, $hash) || $this->request->getPost('username') !== $user) {
            return redirect()->to('backend/login')->with('error', 'เข้าสู่ระบบไม่สำเร็จ กรุณาตรวจสอบข้อมูลหรือลองใหม่ภายหลัง');
        }
        session()->regenerate(true);
        session()->set('admin', true);

        return $this->dashboard();
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('backend/login');
    }
}

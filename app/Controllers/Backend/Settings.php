<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\WebsiteSettingsService;
use CodeIgniter\HTTP\RedirectResponse;

class Settings extends BaseController
{
    public function index(): string
    {
        return view('backend/settings/index', [
            'page'     => 'website-settings',
            'dbConfig' => (new WebsiteSettingsService())->getConfig(),
        ]);
    }

    public function save(): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        try {
            $res = (new WebsiteSettingsService())->updateConfig((array) $this->request->getPost(), $actorId, $token !== '' ? $token : null, true);
            return redirect()->to(site_url('backend/settings'))->with('success', $res['changed'] ? 'บันทึกการตั้งค่าเว็บไซต์แล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}

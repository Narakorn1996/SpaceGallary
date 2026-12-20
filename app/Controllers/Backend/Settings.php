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
        $post    = (array) $this->request->getPost();
        $token   = trim((string) ($post['expected_version_token'] ?? ''));

        try {
            $res = (new WebsiteSettingsService())->updateConfig($post, $actorId, $token !== '' ? $token : null, true);
            $section = (string) ($post['settings_section'] ?? 'all');
            $msg = match (true) {
                ! $res['changed']           => 'ไม่มีการเปลี่ยนแปลงข้อมูล',
                $section === 'reset_wine'   => 'รีเซ็ตการตั้งค่า Wine Mode เป็นค่าเริ่มต้นแล้ว',
                $section === 'reset_payment'=> 'รีเซ็ตการตั้งค่า Payment Methods เป็นค่าเริ่มต้นแล้ว',
                $section === 'social'       => 'บันทึกการตั้งค่า Social Media แล้ว',
                $section === 'payment'      => 'บันทึกการตั้งค่า Payment Methods แล้ว',
                default                     => 'บันทึกการตั้งค่าเว็บไซต์แล้ว',
            };

            return redirect()->to(site_url('backend/settings'))->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}

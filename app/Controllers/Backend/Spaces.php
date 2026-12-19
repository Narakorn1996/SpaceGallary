<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\SpaceService;
use CodeIgniter\HTTP\RedirectResponse;

class Spaces extends BaseController
{
    public function index(): string
    {
        $svc = new SpaceService();
        $editId = (int) $this->request->getGet('edit');

        return view('backend/spaces/index', [
            'page'      => 'manage-spaces',
            'dbSpaces'  => $svc->listAll(),
            'editSpace' => $editId > 0 ? $svc->getById($editId) : null,
        ]);
    }

    public function save(): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $id = (int) $this->request->getPost('id');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        $svc = new SpaceService();

        try {
            $payload = (array) $this->request->getPost();
            if ($id > 0) {
                $res = $svc->update($id, $payload, $actorId, $token !== '' ? $token : null, true);
                return redirect()->to(site_url('backend/spaces?edit=' . $id))->with('success', $res['changed'] ? 'บันทึกข้อมูลพื้นที่เรียบร้อยแล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล');
            }
            $created = $svc->create($payload, $actorId);
            return redirect()->to(site_url('backend/spaces?edit=' . $created['id']))->with('success', 'สร้างพื้นที่เรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function uploadHero(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $file = $this->request->getFile('media_file');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        if (! $file) return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพ');
        try {
            (new SpaceService())->attachHeroMedia($id, $file, $actorId, $token !== '' ? $token : null);
            return redirect()->to(site_url('backend/spaces?edit=' . $id))->with('success', 'อัปโหลดภาพหลักพื้นที่แล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

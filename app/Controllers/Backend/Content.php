<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\ContentSectionService;
use CodeIgniter\HTTP\RedirectResponse;

class Content extends BaseController
{
    public function index(): string
    {
        $svc = new ContentSectionService();
        $editId = (int) $this->request->getGet('edit');

        return view('backend/content/index', [
            'page'        => 'manage-content',
            'dbSections'  => $svc->listAll(),
            'editSection' => $editId > 0 ? $svc->getById($editId) : null,
        ]);
    }

    public function save(): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $id = (int) $this->request->getPost('id');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        $svc = new ContentSectionService();

        try {
            $payload = (array) $this->request->getPost();
            if ($id > 0) {
                $res = $svc->update($id, $payload, $actorId, $token !== '' ? $token : null, true);
                return redirect()->to(site_url('backend/content?edit=' . $id))->with('success', $res['changed'] ? 'บันทึกเนื้อหาเรียบร้อยแล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล');
            }
            $created = $svc->create($payload, $actorId);
            return redirect()->to(site_url('backend/content?edit=' . $created['id']))->with('success', 'สร้างส่วนเนื้อหาเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\JournalService;
use CodeIgniter\HTTP\RedirectResponse;

class Journal extends BaseController
{
    public function index(): string
    {
        return view('backend/journal/index', [
            'page'       => 'manage-journal',
            'dbArticles' => (new JournalService())->listAll(),
        ]);
    }

    public function form(): string
    {
        $id = (int) $this->request->getGet('id');
        $svc = new JournalService();

        return view('backend/journal/form', [
            'page'      => 'journal-form',
            'dbArticle' => $id > 0 ? $svc->getById($id) : null,
        ]);
    }

    public function save(): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $id = (int) $this->request->getPost('id');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        $svc = new JournalService();

        try {
            $payload = (array) $this->request->getPost();
            if ($id > 0) {
                $res = $svc->update($id, $payload, $actorId, $token !== '' ? $token : null, true);
                return redirect()->to(site_url('backend/journal/form?id=' . $id))->with('success', $res['changed'] ? 'บันทึกบทความเรียบร้อยแล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล');
            }
            $created = $svc->create($payload, $actorId);
            return redirect()->to(site_url('backend/journal/form?id=' . $created['id']))->with('success', 'สร้างบทความเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function uploadCover(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $file = $this->request->getFile('media_file');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        if (! $file) return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพ');
        try {
            (new JournalService())->attachCoverMedia($id, $file, $actorId, $token !== '' ? $token : null);
            return redirect()->to(site_url('backend/journal/form?id=' . $id))->with('success', 'อัปโหลดภาพปกบทความแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

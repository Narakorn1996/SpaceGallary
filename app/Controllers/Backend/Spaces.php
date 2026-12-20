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
            if (! array_key_exists('is_open', $payload)) {
                $payload['is_open'] = 0;
            }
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
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพที่ถูกต้อง');
        }
        try {
            (new SpaceService())->attachHeroMedia($id, $file, $actorId, $token !== '' ? $token : null);
            return redirect()->to(site_url('backend/spaces?edit=' . $id))->with('success', 'อัปโหลดภาพหลักพื้นที่แล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function uploadGallery(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $files = $this->request->getFileMultiple('gallery_files');
        if (! is_array($files) || $files === []) {
            $single = $this->request->getFile('gallery_files');
            $files = $single ? [$single] : [];
        }
        $uploaded = 0;
        $svc = new SpaceService();
        try {
            foreach ($files as $file) {
                if ($file && $file->isValid() && ! $file->hasMoved()) {
                    $svc->addGalleryMedia($id, $file, $actorId);
                    $uploaded++;
                }
            }
            if ($uploaded === 0) {
                return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพอย่างน้อย 1 ไฟล์');
            }
            return redirect()->to(site_url('backend/spaces?edit=' . $id))->with('success', "อัปโหลดภาพแกลเลอรี {$uploaded} ภาพแล้ว");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function deleteGallery(int $id, int $spaceMediaId): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        try {
            (new SpaceService())->deleteGalleryMedia($id, $spaceMediaId, $actorId);
            return redirect()->to(site_url('backend/spaces?edit=' . $id))->with('success', 'ลบภาพแกลเลอรีแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reorderGallery(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $raw = (string) $this->request->getPost('ordered_ids');
        $ids = array_values(array_filter(array_map('intval', explode(',', $raw)), static fn ($v) => $v > 0));
        try {
            (new SpaceService())->reorderGalleryMedia($id, $ids, $actorId);
            return redirect()->to(site_url('backend/spaces?edit=' . $id))->with('success', 'จัดเรียงลำดับภาพแกลเลอรีแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

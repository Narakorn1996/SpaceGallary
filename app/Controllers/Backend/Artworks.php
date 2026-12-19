<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\ArtistService;
use App\Services\ArtworkService;
use CodeIgniter\HTTP\RedirectResponse;

class Artworks extends BaseController
{
    public function index(): string
    {
        $search = trim((string) $this->request->getGet('q'));
        $status = trim((string) ($this->request->getGet('status') ?: 'all'));
        $svc = new ArtworkService();
        $artistSvc = new ArtistService();
        $editId = (int) $this->request->getGet('edit');

        return view('backend/artworks/index', [
            'page'       => 'manage-arts',
            'dbArtworks' => $svc->listAll($search, $status),
            'dbArtists'  => $artistSvc->listAll(),
            'editArtwork'=> $editId > 0 ? $svc->getById($editId) : null,
            'search'     => $search,
            'status'     => $status,
        ]);
    }

    public function save(): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $id = (int) $this->request->getPost('id');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        $svc = new ArtworkService();

        try {
            $payload = (array) $this->request->getPost();
            if ($id > 0) {
                $res = $svc->update($id, $payload, $actorId, $token !== '' ? $token : null, true);
                return redirect()->to(site_url('backend/artworks?edit=' . $id))->with('success', $res['changed'] ? 'บันทึกผลงานศิลปะเรียบร้อยแล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล');
            }
            $created = $svc->create($payload, $actorId);
            return redirect()->to(site_url('backend/artworks?edit=' . $created['id']))->with('success', 'สร้างรายการผลงานศิลปะเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function publish(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $publish = (bool) $this->request->getPost('publish');
        try {
            (new ArtworkService())->setPublished($id, $publish, $actorId);
            return redirect()->to(site_url('backend/artworks'))->with('success', $publish ? 'เผยแพร่ผลงานแล้ว' : 'ยกเลิกการเผยแพร่แล้ว');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('backend/artworks'))->with('error', $e->getMessage());
        }
    }

    public function uploadMedia(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $file = $this->request->getFile('media_file');
        $role = (string) ($this->request->getPost('role') ?: 'main');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        if (! $file) {
            return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพ');
        }
        try {
            (new ArtworkService())->attachUploadedMedia($id, $file, $role, $actorId, $token !== '' ? $token : null);
            return redirect()->to(site_url('backend/artworks?edit=' . $id))->with('success', 'อัปโหลดภาพผลงานเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\ArtistService;
use App\Services\ArtworkService;
use CodeIgniter\HTTP\RedirectResponse;

class Artworks extends BaseController
{
    private const SERIES_THEMES = [
        'Lotus & Water',
        'Birds & Forest',
        'Nightfall',
        'Portrait & Figure',
        'Landscape',
        'Abstract',
        'Other',
        'Lives in Imagination',
        'Mystical Creatures'
    ];

    public function index(): string
    {
        $search = trim((string) $this->request->getGet('q'));
        $status = trim((string) ($this->request->getGet('status') ?: 'all'));
        $svc = new ArtworkService();
        $artistSvc = new ArtistService();
        $editId = (int) $this->request->getGet('edit');

        return view('backend/artworks/index', [
            'page'            => 'manage-arts',
            'dbArtworks'      => $svc->listAll($search, $status),
            'dbArtists'       => $artistSvc->listAll(),
            'artistGalleries' => $svc->listArtistGalleries(),
            'seriesThemes'    => self::SERIES_THEMES,
            'editArtwork'     => $editId > 0 ? $svc->getById($editId) : null,
            'search'          => $search,
            'status'          => $status,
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
            if (!array_key_exists('is_price_tbc', $payload)) {
                $payload['is_price_tbc'] = 0;
            }
            if (!array_key_exists('show_in_shop', $payload)) {
                $payload['show_in_shop'] = 0;
            }
            if (!empty($payload['clear_video'])) {
                $payload['video_url'] = '';
                $payload['video_title'] = '';
            }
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
        $role = (string) ($this->request->getPost('role') ?: 'main');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        $svc = new ArtworkService();

        try {
            if ($role === 'additional') {
                $files = $this->request->getFileMultiple('extra_files');
                if (!is_array($files) || $files === []) {
                    $single = $this->request->getFile('media_file');
                    $files = $single ? [$single] : [];
                }
                $count = 0;
                foreach ($files as $f) {
                    if ($f && $f->isValid() && !$f->hasMoved()) {
                        $svc->attachUploadedMedia($id, $f, 'additional', $actorId, null);
                        $count++;
                    }
                }
                if ($count === 0) {
                    return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพอย่างน้อย 1 ไฟล์');
                }
                return redirect()->to(site_url('backend/artworks?edit=' . $id))->with('success', "อัปโหลดภาพเพิ่มเติม {$count} ภาพแล้ว");
            }

            $file = $this->request->getFile('media_file');
            if (!$file || !$file->isValid()) {
                return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพที่ถูกต้อง');
            }
            $svc->attachUploadedMedia($id, $file, 'main', $actorId, $token !== '' ? $token : null);
            return redirect()->to(site_url('backend/artworks?edit=' . $id))->with('success', 'อัปโหลดภาพหลักผลงานเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function attachGallery(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $mediaId = (int) $this->request->getPost('media_id');
        $role = (string) ($this->request->getPost('role') ?: 'main');
        try {
            (new ArtworkService())->attachExistingMedia($id, $mediaId, $role, $actorId);
            return redirect()->to(site_url('backend/artworks?edit=' . $id))->with('success', 'เลือกภาพจากแกลเลอรีศิลปินเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function updateImage(int $id, int $imageId): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        try {
            (new ArtworkService())->updateImage($id, $imageId, (array) $this->request->getPost(), $actorId);
            return redirect()->to(site_url('backend/artworks?edit=' . $id))->with('success', 'อัปเดตข้อมูลภาพเพิ่มเติมแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function deleteImage(int $id, int $imageId): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        try {
            (new ArtworkService())->deleteImage($id, $imageId, $actorId);
            return redirect()->to(site_url('backend/artworks?edit=' . $id))->with('success', 'ลบภาพเพิ่มเติมแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

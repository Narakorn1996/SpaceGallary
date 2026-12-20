<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\ArtistService;
use App\Services\MediaStorageService;
use CodeIgniter\HTTP\RedirectResponse;

class Artists extends BaseController
{
    private const CHILD_ROUTE_MAP = [
        'education'    => 'artist_education',
        'exhibitions'  => 'artist_exhibitions',
        'gallery'      => 'artist_gallery_images',
        'videos'       => 'artist_videos',
        'social-links' => 'artist_social_links',
        'awards'       => 'artist_awards',
    ];

    public function index(): string
    {
        $search = trim((string) $this->request->getGet('q'));
        $status = trim((string) ($this->request->getGet('status') ?: 'all'));
        $service = new ArtistService();

        return view('backend/artists/index', [
            'page'      => 'manage-artists',
            'dbArtists' => $service->listAll($search, $status),
            'search'    => $search,
            'status'    => $status,
        ]);
    }

    public function form(): string
    {
        $id = (int) $this->request->getGet('id');
        $code = trim((string) $this->request->getGet('artist'));
        $service = new ArtistService();
        $artist = null;
        if ($id > 0) {
            $artist = $service->getById($id);
        } elseif ($code !== '') {
            $artist = $service->getBySlugOrCode($code, false);
        }

        return view('backend/artists/form', [
            'page'       => 'artist-form',
            'dbArtist'   => $artist,
            'dbArtworks' => (new \App\Services\ArtworkService())->listAll(),
        ]);
    }

    public function save(): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $id = (int) $this->request->getPost('id');
        $expectedToken = trim((string) ($this->request->getPost('expected_version_token') ?: $this->request->getPost('expected_updated_at')));
        $service = new ArtistService();

        try {
            $payload = $this->request->getPost();
            if ($id > 0) {
                $res = $service->updateArtist($id, $payload, $actorId, $expectedToken !== '' ? $expectedToken : null, true);
                if (array_key_exists('is_published', $payload)) {
                    $service->setPublished($id, ! empty($payload['is_published']), $actorId);
                }
                $msg = $res['changed'] ? 'บันทึกการแก้ไขข้อมูลศิลปินเรียบร้อยแล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล';
                return redirect()->to(site_url('backend/artists/form?id=' . $id))->with('success', $msg);
            }

            $created = $service->createArtist($payload, $actorId);
            if (! empty($payload['is_published'])) {
                $service->setPublished((int) $created['id'], true, $actorId);
            }
            return redirect()->to(site_url('backend/artists/form?id=' . $created['id']))->with('success', 'สร้างโปรไฟล์ศิลปินเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function publish(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $publish = (bool) $this->request->getPost('publish');
        $service = new ArtistService();

        try {
            $service->setPublished($id, $publish, $actorId);
            return redirect()->to(site_url('backend/artists'))->with('success', $publish ? 'เผยแพร่ศิลปินแล้ว' : 'ยกเลิกการเผยแพร่แล้ว');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('backend/artists'))->with('error', $e->getMessage());
        }
    }

    public function archive(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $archive = (bool) $this->request->getPost('archive');
        $service = new ArtistService();

        try {
            $service->setArchived($id, $archive, $actorId);
            return redirect()->to(site_url('backend/artists'))->with('success', $archive ? 'จัดเก็บศิลปินแล้ว' : 'กู้คืนศิลปินแล้ว');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('backend/artists'))->with('error', $e->getMessage());
        }
    }

    public function uploadMedia(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $file = $this->request->getFile('media_file');
        $role = (string) ($this->request->getPost('role') ?: 'portrait');
        $expectedToken = trim((string) ($this->request->getPost('expected_version_token') ?: ''));

        if (! $file) {
            return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพ');
        }

        try {
            $mediaSvc = new MediaStorageService();
            $artistSvc = new ArtistService();
            $artistSvc->attachUploadedMedia(
                $id,
                $file,
                $role,
                (array) $this->request->getPost(),
                $actorId,
                $mediaSvc,
                $expectedToken !== '' ? $expectedToken : null
            );

            return redirect()->to(site_url('backend/artists/form?id=' . $id))->with('success', 'อัปโหลดภาพเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function saveChild(int $id, string $section): RedirectResponse
    {
        if (! isset(self::CHILD_ROUTE_MAP[$section])) {
            return redirect()->back()->with('error', 'Unsupported artist section.');
        }
        $actorId = (int) session('admin_user_id');
        $rowId = (int) $this->request->getPost('row_id');
        $service = new ArtistService();

        try {
            $service->saveChildRecord(self::CHILD_ROUTE_MAP[$section], $id, (array) $this->request->getPost(), $actorId, $rowId > 0 ? $rowId : null);
            return redirect()->to(site_url('backend/artists/form?id=' . $id))->with('success', 'บันทึกข้อมูลย่อยเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function deleteChild(int $id, string $section, int $rowId): RedirectResponse
    {
        if (! isset(self::CHILD_ROUTE_MAP[$section])) {
            return redirect()->back()->with('error', 'Unsupported artist section.');
        }
        $actorId = (int) session('admin_user_id');
        $service = new ArtistService();

        try {
            $service->deleteChildRecord(self::CHILD_ROUTE_MAP[$section], $id, $rowId, $actorId);
            return redirect()->to(site_url('backend/artists/form?id=' . $id))->with('success', 'ลบรายการย่อยเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reorderChild(int $id, string $section): RedirectResponse
    {
        if (! isset(self::CHILD_ROUTE_MAP[$section])) {
            return redirect()->back()->with('error', 'Unsupported artist section.');
        }
        $actorId = (int) session('admin_user_id');
        $orderedIds = (array) $this->request->getPost('ordered_ids');
        $service = new ArtistService();

        try {
            $service->reorderChildRecords(self::CHILD_ROUTE_MAP[$section], $id, $orderedIds, $actorId);
            return redirect()->to(site_url('backend/artists/form?id=' . $id))->with('success', 'จัดลำดับรายการเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

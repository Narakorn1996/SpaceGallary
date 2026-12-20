<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\ArtistService;
use App\Services\ExhibitionService;
use App\Services\JournalService;
use CodeIgniter\HTTP\RedirectResponse;

class Journal extends BaseController
{
    public function index(): string
    {
        $search = trim((string) $this->request->getGet('q'));
        $pillar = trim((string) ($this->request->getGet('pillar') ?: 'all'));
        $status = trim((string) ($this->request->getGet('status') ?: 'all'));
        $page   = max(1, (int) ($this->request->getGet('page') ?: 1));
        $perPage = 8;

        $all = (new JournalService())->listAll($search, $pillar, $status);
        $total = count($all);
        $totalPages = max(1, (int) ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $slice = array_slice($all, ($page - 1) * $perPage, $perPage);

        return view('backend/journal/index', [
            'page'         => 'manage-journal',
            'dbArticles'   => $slice,
            'totalCount'   => $total,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'search'       => $search,
            'pillar'       => $pillar,
            'status'       => $status,
            'pillarLabels' => JournalService::PILLAR_LABELS,
        ]);
    }

    public function form(): string
    {
        $id = (int) $this->request->getGet('id');
        $svc = new JournalService();

        return view('backend/journal/form', [
            'page'          => 'journal-form',
            'dbArticle'     => $id > 0 ? $svc->getById($id) : null,
            'dbArtists'     => (new ArtistService())->listAll(),
            'dbExhibitions' => (new ExhibitionService())->listAll(),
            'pillarLabels'  => JournalService::PILLAR_LABELS,
            'openPreview'   => ((string) $this->request->getGet('preview')) === '1',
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
                return redirect()->to(site_url('backend/journal/form?id=' . $id))
                    ->with('success', $res['changed'] ? 'บันทึกบทความเรียบร้อยแล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล');
            }
            $created = $svc->create($payload, $actorId);
            return redirect()->to(site_url('backend/journal/form?id=' . $created['id']))
                ->with('success', 'สร้างบทความเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function archive(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        try {
            (new JournalService())->archive($id, $actorId);
            return redirect()->to(site_url('backend/journal'))->with('success', 'จัดเก็บบทความ (Archived) เรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('backend/journal'))->with('error', $e->getMessage());
        }
    }

    public function uploadCover(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $file = $this->request->getFile('media_file');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        if (! $file) {
            return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพ');
        }
        try {
            (new JournalService())->attachCoverMedia($id, $file, $actorId, $token !== '' ? $token : null);
            return redirect()->to(site_url('backend/journal/form?id=' . $id))->with('success', 'อัปโหลดภาพปกบทความแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function uploadImages(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $files = $this->request->getFileMultiple('extra_files');
        if (! $files) {
            $single = $this->request->getFile('extra_file');
            $files = $single ? [$single] : [];
        }
        $captionEn = (string) $this->request->getPost('caption_en');
        $captionTh = (string) $this->request->getPost('caption_th');

        $svc = new JournalService();
        $uploaded = 0;
        try {
            foreach ($files as $f) {
                if ($f && $f->isValid() && ! $f->hasMoved()) {
                    $svc->addImage($id, $f, $actorId, $captionEn, $captionTh);
                    $uploaded++;
                }
            }
            if ($uploaded === 0) {
                return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพอย่างน้อย 1 ไฟล์');
            }
            return redirect()->to(site_url('backend/journal/form?id=' . $id . '#tab-3'))
                ->with('success', "อัปโหลดภาพประกอบ {$uploaded} ภาพเรียบร้อยแล้ว");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function updateImage(int $id, int $imageId): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        try {
            (new JournalService())->updateImage($id, $imageId, (array) $this->request->getPost(), $actorId);
            return redirect()->to(site_url('backend/journal/form?id=' . $id . '#tab-3'))
                ->with('success', 'อัปเดตรายละเอียดภาพแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function replaceImage(int $id, int $imageId): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $file = $this->request->getFile('replace_file');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพใหม่');
        }
        try {
            (new JournalService())->replaceImage($id, $imageId, $file, $actorId);
            return redirect()->to(site_url('backend/journal/form?id=' . $id . '#tab-3'))
                ->with('success', 'เปลี่ยนภาพประกอบเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function deleteImage(int $id, int $imageId): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        try {
            (new JournalService())->deleteImage($id, $imageId, $actorId);
            return redirect()->to(site_url('backend/journal/form?id=' . $id . '#tab-3'))
                ->with('success', 'ลบภาพประกอบออกจากบทความแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reorderImages(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $imageId = (int) $this->request->getPost('image_id');
        $direction = ((string) $this->request->getPost('direction')) === 'up' ? 'up' : 'down';
        try {
            (new JournalService())->reorderImages($id, $imageId, $direction, $actorId);
            return redirect()->to(site_url('backend/journal/form?id=' . $id . '#tab-3'));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Services\ArtistService;
use App\Services\ArtworkService;
use App\Services\ExhibitionService;
use App\Services\SpaceService;
use CodeIgniter\HTTP\RedirectResponse;

class Exhibitions extends BaseController
{
    public function index(): string
    {
        $svc = new ExhibitionService();
        $editId = (int) $this->request->getGet('edit');

        return view('backend/exhibitions/index', [
            'page'           => 'manage-exhibitions',
            'dbExhibitions'  => $svc->listAll(),
            'dbArtists'      => (new ArtistService())->listAll(),
            'dbSpaces'       => (new SpaceService())->listAll(),
            'dbArtworks'     => (new ArtworkService())->listAll(),
            'editExhibition' => $editId > 0 ? $svc->getById($editId) : null,
        ]);
    }

    public function save(): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $id = (int) $this->request->getPost('id');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        $svc = new ExhibitionService();

        try {
            $payload = (array) $this->request->getPost();
            if (! array_key_exists('currently_exhibiting', $payload)) {
                $payload['currently_exhibiting'] = 0;
            }
            if (! array_key_exists('is_published', $payload)) {
                $payload['is_published'] = 0;
            }
            $selectedArtIds = isset($payload['exh_art_ids']) && is_array($payload['exh_art_ids'])
                ? $payload['exh_art_ids']
                : [];
            $syncArtworksFlag = ! empty($payload['sync_artworks_present']);

            if ($id > 0) {
                $res = $svc->update($id, $payload, $actorId, $token !== '' ? $token : null, true);
                if ($syncArtworksFlag) {
                    $svc->syncArtworks($id, $selectedArtIds, $actorId);
                }
                return redirect()->to(site_url('backend/exhibitions?edit=' . $id))->with('success', $res['changed'] || $syncArtworksFlag ? 'บันทึกนิทรรศการเรียบร้อยแล้ว' : 'ไม่มีการเปลี่ยนแปลงข้อมูล');
            }
            $created = $svc->create($payload, $actorId);
            if ($syncArtworksFlag && $selectedArtIds !== []) {
                $svc->syncArtworks((int) $created['id'], $selectedArtIds, $actorId);
            }
            return redirect()->to(site_url('backend/exhibitions?edit=' . $created['id']))->with('success', 'สร้างนิทรรศการเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function publish(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $publish = (bool) $this->request->getPost('publish');
        try {
            (new ExhibitionService())->setPublished($id, $publish, $actorId);
            return redirect()->to(site_url('backend/exhibitions'))->with('success', $publish ? 'เผยแพร่นิทรรศการแล้ว' : 'ยกเลิกการเผยแพร่แล้ว');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('backend/exhibitions'))->with('error', $e->getMessage());
        }
    }

    public function linkArtwork(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $artworkId = (int) $this->request->getPost('artwork_id');
        $order = (int) ($this->request->getPost('display_order') ?: 1);
        try {
            (new ExhibitionService())->linkArtwork($id, $artworkId, $order, $actorId);
            return redirect()->to(site_url('backend/exhibitions?edit=' . $id))->with('success', 'เชื่อมโยงผลงานเข้าสู่นิทรรศการแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function unlinkArtwork(int $id, int $artworkId): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        try {
            (new ExhibitionService())->unlinkArtwork($id, $artworkId, $actorId);
            return redirect()->to(site_url('backend/exhibitions?edit=' . $id))->with('success', 'ถอดผลงานออกจากนิทรรศการแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function uploadCover(int $id): RedirectResponse
    {
        $actorId = (int) session('admin_user_id');
        $file = $this->request->getFile('media_file');
        $token = trim((string) $this->request->getPost('expected_version_token'));
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'กรุณาเลือกไฟล์ภาพที่ถูกต้อง');
        }
        try {
            (new ExhibitionService())->attachCoverMedia($id, $file, $actorId, $token !== '' ? $token : null);
            return redirect()->to(site_url('backend/exhibitions?edit=' . $id))->with('success', 'อัปโหลดภาพปกนิทรรศการแล้ว');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

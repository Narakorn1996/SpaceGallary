<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Artworks Domain Service (SG-CI4-P06B).
 * Enforces NP-01..NP-13 USD/TBC pricing invariants, shared media references,
 * artwork_images gallery CRUD/reordering, optimistic concurrency, and AuditService.
 */
class ArtworkService extends AbstractEntityService
{
    private const MUTABLE_FIELDS = [
        'artist_id', 'title_en', 'title_th', 'series_theme', 'medium_tech',
        'dimensions', 'year_label', 'description_en', 'description_th',
        'price_usd', 'currency', 'is_price_tbc', 'status', 'main_media_id',
        'video_url', 'video_title', 'show_in_shop', 'is_demo_sample', 'display_order',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function listAll(string $search = '', string $status = 'all'): array
    {
        $b = $this->db->table('artworks aw')
            ->select('aw.*, a.name_en AS artist_name_en, a.slug AS artist_slug, m.media_uid AS main_media_uid')
            ->join('artists a', 'a.id = aw.artist_id', 'left')
            ->join('media_assets m', 'm.id = aw.main_media_id', 'left');

        if ($search !== '') {
            $b->groupStart()
                ->like('aw.title_en', $search)
                ->orLike('aw.title_th', $search)
                ->orLike('aw.artwork_code', $search)
            ->groupEnd();
        }
        if ($status === 'published') {
            $b->where('aw.is_published', 1);
        } elseif ($status === 'draft') {
            $b->where('aw.is_published', 0);
        }

        return $b->orderBy('aw.display_order', 'ASC')->orderBy('aw.id', 'ASC')->get()->getResultArray();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublishedShopList(?string $artistSlug = null): array
    {
        $b = $this->db->table('artworks aw')
            ->select('aw.*, a.name_en AS artist_name_en, a.name_th AS artist_name_th, a.slug AS artist_slug, m.media_uid AS main_media_uid')
            ->join('artists a', 'a.id = aw.artist_id')
            ->join('media_assets m', 'm.id = aw.main_media_id', 'left')
            ->where([
                'aw.is_published' => 1,
                'aw.show_in_shop' => 1,
                'a.is_published'  => 1,
                'a.is_archived'   => 0,
            ]);

        if ($artistSlug !== null && trim($artistSlug) !== '') {
            $b->where('a.slug', trim($artistSlug));
        }

        return $b->orderBy('aw.display_order', 'ASC')->orderBy('aw.id', 'ASC')->get()->getResultArray();
    }

    /**
     * Published artworks belonging to published non-archived artists (for public enquiry page).
     *
     * @return list<array<string, mixed>>
     */
    public function getPublishedForEnquiry(): array
    {
        return $this->db->table('artworks aw')
            ->select('aw.*, a.name_en AS artist_name_en, a.name_th AS artist_name_th, a.slug AS artist_slug, m.media_uid AS main_media_uid')
            ->join('artists a', 'a.id = aw.artist_id')
            ->join('media_assets m', 'm.id = aw.main_media_id', 'left')
            ->where([
                'aw.is_published' => 1,
                'a.is_published'  => 1,
                'a.is_archived'   => 0,
            ])
            ->orderBy('aw.display_order', 'ASC')
            ->orderBy('aw.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $row = $this->db->table('artworks aw')
            ->select('aw.*, a.name_en AS artist_name_en, a.slug AS artist_slug, m.media_uid AS main_media_uid')
            ->join('artists a', 'a.id = aw.artist_id', 'left')
            ->join('media_assets m', 'm.id = aw.main_media_id', 'left')
            ->where('aw.id', $id)
            ->get()
            ->getRowArray();

        if (! $row) {
            return null;
        }
        $row['version_token'] = self::versionToken($row);
        $row['images'] = $this->db->table('artwork_images i')
            ->select('i.*, m.media_uid, m.mime_type')
            ->join('media_assets m', 'm.id = i.media_id')
            ->where('i.artwork_id', $id)
            ->orderBy('i.display_order', 'ASC')
            ->orderBy('i.id', 'ASC')
            ->get()
            ->getResultArray();

        return $row;
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function create(array $input, int $actorId): array
    {
        $titleEn = trim((string) ($input['title_en'] ?? ''));
        $artistId = (int) ($input['artist_id'] ?? 0);
        if ($titleEn === '' || $artistId <= 0) {
            throw new \InvalidArgumentException('Artwork title_en and valid artist_id are required.');
        }

        $code = strtoupper(trim((string) ($input['artwork_code'] ?? '')));
        if ($code === '') {
            $code = 'AW-' . strtoupper(bin2hex(random_bytes(4)));
        }

        $isTbc = array_key_exists('is_price_tbc', $input) ? $this->boolInt($input['is_price_tbc']) : 1;
        $priceUsd = null;
        if (! $isTbc) {
            $rawPrice = trim((string) ($input['price_usd'] ?? ''));
            if ($rawPrice === '' || ! is_numeric($rawPrice) || (float) $rawPrice < 0) {
                throw new \InvalidArgumentException('Non-negative USD price is required when TBC is off.');
            }
            $priceUsd = number_format((float) $rawPrice, 2, '.', '');
        }

        $videoUrl = $this->strOrNull($input, 'video_url');
        if ($videoUrl !== null) {
            $parsed = ArtistService::parseVideoUrl($videoUrl);
            $videoUrl = $parsed['source_url'];
        }

        $rawStatus = (string) ($input['status'] ?? 'available');
        $statusVal = in_array($rawStatus, ['available', 'reserved', 'sold'], true) ? $rawStatus : 'available';

        $now = AuditService::utcNow();
        $row = [
            'artwork_code'   => $code,
            'artist_id'      => $artistId,
            'title_en'       => $titleEn,
            'title_th'       => $this->strOrNull($input, 'title_th'),
            'series_theme'   => $this->strOrNull($input, 'series_theme'),
            'medium_tech'    => $this->strOrNull($input, 'medium_tech'),
            'dimensions'     => $this->strOrNull($input, 'dimensions'),
            'year_label'     => $this->strOrNull($input, 'year_label'),
            'description_en' => $this->strOrNull($input, 'description_en'),
            'description_th' => $this->strOrNull($input, 'description_th'),
            'price_usd'      => $priceUsd,
            'currency'       => 'USD',
            'is_price_tbc'   => $isTbc,
            'status'         => $statusVal,
            'main_media_id'  => ! empty($input['main_media_id']) ? (int) $input['main_media_id'] : null,
            'video_url'      => $videoUrl,
            'video_title'    => $this->strOrNull($input, 'video_title'),
            'is_published'   => 0,
            'show_in_shop'   => array_key_exists('show_in_shop', $input) ? $this->boolInt($input['show_in_shop']) : 1,
            'is_demo_sample' => $this->boolInt($input['is_demo_sample'] ?? 0),
            'display_order'  => max(1, (int) ($input['display_order'] ?? 1)),
            'created_by'     => $actorId,
            'created_at'     => $now,
            'updated_by'     => null,
            'updated_at'     => null,
        ];

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start artwork create transaction.');
        }
        try {
            if ($this->db->table('artworks')->insert($row) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to insert artwork ({$err['code']}): {$err['message']}");
            }
            $id = (int) $this->db->insertID();
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'artworks',
                'entity_type' => 'artworks',
                'entity_id'   => $code,
                'action'      => 'create',
                'new_values'  => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit artwork creation.');
            }

            return $this->getById($id);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * @param array<string, mixed> $input
     * @return array{artwork: array<string, mixed>, changed: bool}
     */
    public function update(int $id, array $input, int $actorId, ?string $expectedToken = null, bool $requireToken = true): array
    {
        $ownsTx = ($this->db->transDepth === 0);
        if ($ownsTx && ! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start artwork update transaction.');
        }
        try {
            $current = $this->db->query('SELECT * FROM artworks WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) {
                throw new \RuntimeException('Artwork not found.');
            }
            $this->assertVersionToken($current, $expectedToken, $requireToken);

            $data = [];
            foreach (self::MUTABLE_FIELDS as $f) {
                $data[$f] = $current[$f] ?? null;
            }
            if (array_key_exists('title_en', $input)) {
                $t = trim((string) $input['title_en']);
                if ($t === '') {
                    throw new \InvalidArgumentException('Artwork title_en cannot be empty.');
                }
                $data['title_en'] = $t;
            }
            if (array_key_exists('artist_id', $input)) {
                $data['artist_id'] = (int) $input['artist_id'];
            }
            foreach (['title_th', 'series_theme', 'medium_tech', 'dimensions', 'year_label', 'description_en', 'description_th', 'video_title'] as $sf) {
                if (array_key_exists($sf, $input)) {
                    $data[$sf] = $this->strOrNull($input, $sf);
                }
            }
            if (array_key_exists('video_url', $input)) {
                $vu = $this->strOrNull($input, 'video_url');
                $data['video_url'] = $vu !== null ? ArtistService::parseVideoUrl($vu)['source_url'] : null;
            }
            if (array_key_exists('is_price_tbc', $input)) {
                $data['is_price_tbc'] = $this->boolInt($input['is_price_tbc']);
            }
            if ((int) $data['is_price_tbc'] === 1) {
                $data['price_usd'] = null;
            } elseif (array_key_exists('price_usd', $input)) {
                $rp = trim((string) $input['price_usd']);
                if ($rp === '' || ! is_numeric($rp) || (float) $rp < 0) {
                    throw new \InvalidArgumentException('Valid non-negative USD price required.');
                }
                $data['price_usd'] = number_format((float) $rp, 2, '.', '');
            }
            $data['currency'] = 'USD';
            if (array_key_exists('status', $input) && in_array((string) $input['status'], ['available', 'reserved', 'sold'], true)) {
                $data['status'] = (string) $input['status'];
            }
            foreach (['show_in_shop', 'is_demo_sample'] as $bf) {
                if (array_key_exists($bf, $input)) {
                    $data[$bf] = $this->boolInt($input[$bf]);
                }
            }
            if (array_key_exists('display_order', $input)) {
                $data['display_order'] = max(1, (int) $input['display_order']);
            }
            if (! empty($input['clear_main_media_id'])) {
                $data['main_media_id'] = null;
            } elseif (array_key_exists('main_media_id', $input)) {
                $data['main_media_id'] = ! empty($input['main_media_id']) ? (int) $input['main_media_id'] : null;
            }

            $diff = $this->audit->diffFields($current, $data, self::MUTABLE_FIELDS);
            if ($diff['new'] === []) {
                if ($ownsTx) $this->db->transCommit();
                return ['artwork' => $this->getById($id), 'changed' => false];
            }

            $now = AuditService::utcNow();
            if ($this->db->table('artworks')->where('id', $id)->update($diff['new'] + ['updated_by' => $actorId, 'updated_at' => $now]) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to update artwork ({$err['code']}): {$err['message']}");
            }
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'artworks',
                'entity_type' => 'artworks',
                'entity_id'   => (string) $current['artwork_code'],
                'action'      => 'update',
                'old_values'  => $diff['old'],
                'new_values'  => $diff['new'],
            ]);
            if ($ownsTx && ($this->db->transStatus() === false || ! $this->db->transCommit())) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit artwork update.');
            }

            return ['artwork' => $this->getById($id), 'changed' => true];
        } catch (\Throwable $e) {
            if ($ownsTx) $this->db->transRollback();
            throw $e;
        }
    }

    public function setPublished(int $id, bool $publish, int $actorId): array
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start artwork publish transaction.');
        }
        try {
            $current = $this->db->query('SELECT * FROM artworks WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) throw new \RuntimeException('Artwork not found.');
            $val = $publish ? 1 : 0;
            if ((int) $current['is_published'] !== $val) {
                $now = AuditService::utcNow();
                $this->db->table('artworks')->where('id', $id)->update(['is_published' => $val, 'updated_by' => $actorId, 'updated_at' => $now]);
                $this->audit->record($this->db, [
                    'actor_id'    => $actorId,
                    'actor_type'  => 'admin_user',
                    'module'      => 'artworks',
                    'entity_type' => 'artworks',
                    'entity_id'   => (string) $current['artwork_code'],
                    'action'      => $publish ? 'publish' : 'unpublish',
                    'old_values'  => ['is_published' => (int) $current['is_published']],
                    'new_values'  => ['is_published' => $val],
                ]);
            }
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit artwork publish.');
            }
            return $this->getById($id);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function attachUploadedMedia(int $artworkId, UploadedFile $file, string $role, int $actorId, ?string $expectedToken = null): array
    {
        if (! in_array($role, ['main', 'additional'], true)) {
            throw new \InvalidArgumentException('Unsupported artwork media role.');
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start artwork media transaction.');
        }
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private', MediaStorageService::ARTWORK_MAX_BYTES);
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];

            if ($role === 'main') {
                $this->update($artworkId, ['main_media_id' => (int) $asset['id']], $actorId, $expectedToken, $expectedToken !== null);
            } else {
                $now = AuditService::utcNow();
                $imgRow = [
                    'artwork_id'    => $artworkId,
                    'media_id'      => (int) $asset['id'],
                    'image_code'    => 'awi-' . bin2hex(random_bytes(5)),
                    'role'          => 'additional',
                    'display_order' => 1,
                    'is_published'  => 1,
                    'created_by'    => $actorId,
                    'created_at'    => $now,
                    'updated_by'    => null,
                    'updated_at'    => null,
                ];
                $this->db->table('artwork_images')->insert($imgRow);
                $this->audit->record($this->db, [
                    'actor_id'    => $actorId,
                    'actor_type'  => 'admin_user',
                    'module'      => 'artworks',
                    'entity_type' => 'artwork_images',
                    'entity_id'   => (string) $this->db->insertID(),
                    'action'      => 'create',
                    'new_values'  => $imgRow,
                ]);
            }

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) unlink($storedPath);
                throw new \RuntimeException('Failed to commit artwork media attachment.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) unlink($storedPath);
            throw $e;
        }
    }

    /**
     * @return array<int, list<array<string, mixed>>>
     */
    public function listArtistGalleries(): array
    {
        $rows = $this->db->table('artist_gallery_images gi')
            ->select('gi.artist_id, gi.media_id, gi.caption_en, m.media_uid')
            ->join('media_assets m', 'm.id = gi.media_id')
            ->orderBy('gi.artist_id', 'ASC')
            ->orderBy('gi.display_order', 'ASC')
            ->get()
            ->getResultArray();
        $map = [];
        foreach ($rows as $r) {
            $map[(int) $r['artist_id']][] = [
                'media_id' => (int) $r['media_id'],
                'media_uid'=> (string) $r['media_uid'],
                'caption'  => (string) ($r['caption_en'] ?? ''),
            ];
        }
        return $map;
    }

    public function attachExistingMedia(int $artworkId, int $mediaId, string $role, int $actorId): void
    {
        if (! in_array($role, ['main', 'additional'], true)) {
            throw new \InvalidArgumentException('Unsupported artwork media role.');
        }
        $asset = $this->db->table('media_assets')->where('id', $mediaId)->get()->getRowArray();
        if (! $asset) {
            throw new \RuntimeException('Selected media asset not found.');
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start attach media tx.');
        }
        try {
            if ($role === 'main') {
                $this->update($artworkId, ['main_media_id' => $mediaId], $actorId, null, false);
            } else {
                $maxOrd = (int) ($this->db->table('artwork_images')->selectMax('display_order')->where('artwork_id', $artworkId)->get()->getRowArray()['display_order'] ?? 0);
                $now = AuditService::utcNow();
                $imgRow = [
                    'artwork_id'    => $artworkId,
                    'media_id'      => $mediaId,
                    'image_code'    => 'awi-' . bin2hex(random_bytes(5)),
                    'role'          => 'additional',
                    'display_order' => $maxOrd + 1,
                    'is_published'  => 1,
                    'created_by'    => $actorId,
                    'created_at'    => $now,
                    'updated_by'    => null,
                    'updated_at'    => null,
                ];
                $this->db->table('artwork_images')->insert($imgRow);
                $this->audit->record($this->db, [
                    'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'artworks',
                    'entity_type' => 'artwork_images', 'entity_id' => (string) $this->db->insertID(),
                    'action' => 'create', 'new_values' => $imgRow,
                ]);
            }
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit attach media.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function updateImage(int $artworkId, int $imageId, array $input, int $actorId): void
    {
        $row = $this->db->table('artwork_images')->where(['id' => $imageId, 'artwork_id' => $artworkId])->get()->getRowArray();
        if (! $row) {
            throw new \RuntimeException('Artwork image not found.');
        }
        $role = in_array((string) ($input['role'] ?? 'additional'), ['main', 'detail', 'additional', 'process'], true)
            ? (string) ($input['role'] ?? 'additional') : (string) $row['role'];
        $update = [
            'role'          => $role,
            'display_order' => max(1, (int) ($input['display_order'] ?? $row['display_order'])),
            'is_published'  => $this->boolInt($input['is_published'] ?? 0),
            'updated_by'    => $actorId,
            'updated_at'    => AuditService::utcNow(),
        ];
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start image update tx.');
        }
        try {
            $this->db->table('artwork_images')->where(['id' => $imageId, 'artwork_id' => $artworkId])->update($update);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'artworks',
                'entity_type' => 'artwork_images', 'entity_id' => (string) $imageId,
                'action' => 'update', 'new_values' => $update,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit image update.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function deleteImage(int $artworkId, int $imageId, int $actorId): void
    {
        $row = $this->db->table('artwork_images')->where(['id' => $imageId, 'artwork_id' => $artworkId])->get()->getRowArray();
        if (! $row) {
            throw new \RuntimeException('Artwork image not found.');
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start image delete tx.');
        }
        try {
            $this->db->table('artwork_images')->where(['id' => $imageId, 'artwork_id' => $artworkId])->delete();
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'artworks',
                'entity_type' => 'artwork_images', 'entity_id' => (string) $imageId,
                'action' => 'delete', 'old_values' => ['artwork_id' => $artworkId, 'media_id' => (int) $row['media_id']],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit image delete.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Exhibitions Domain Service (SG-CI4-P06B).
 */
class ExhibitionService extends AbstractEntityService
{
    private const MUTABLE_FIELDS = [
        'slug', 'title_en', 'title_th', 'lead_artist_id', 'space_id', 'venue',
        'date_range_label', 'start_date', 'end_date', 'description_en',
        'description_th', 'cover_media_id', 'is_published', 'currently_exhibiting', 'display_order',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function listAll(): array
    {
        return $this->db->table('exhibitions e')
            ->select('e.*, a.name_en AS lead_artist_name, s.name_en AS space_name, m.media_uid AS cover_media_uid')
            ->join('artists a', 'a.id = e.lead_artist_id', 'left')
            ->join('spaces s', 's.id = e.space_id', 'left')
            ->join('media_assets m', 'm.id = e.cover_media_id', 'left')
            ->orderBy('e.display_order', 'ASC')
            ->orderBy('e.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublished(): array
    {
        return $this->db->table('exhibitions e')
            ->select('e.*, a.name_en AS lead_artist_name, m.media_uid AS cover_media_uid')
            ->join('artists a', 'a.id = e.lead_artist_id', 'left')
            ->join('media_assets m', 'm.id = e.cover_media_id', 'left')
            ->where('e.is_published', 1)
            ->orderBy('e.display_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getById(int $id): ?array
    {
        $row = $this->db->table('exhibitions e')
            ->select('e.*, a.name_en AS lead_artist_name, a.slug AS lead_artist_slug, s.name_en AS space_name_en, s.slug AS space_slug, m.media_uid AS cover_media_uid')
            ->join('artists a', 'a.id = e.lead_artist_id', 'left')
            ->join('spaces s', 's.id = e.space_id', 'left')
            ->join('media_assets m', 'm.id = e.cover_media_id', 'left')
            ->where('e.id', $id)
            ->get()
            ->getRowArray();
        if (! $row) return null;
        $row['version_token'] = self::versionToken($row);
        $row['artworks'] = $this->db->table('exhibition_artworks ea')
            ->select('ea.*, aw.artwork_code, aw.title_en, aw.price_usd, aw.is_price_tbc, aw.status AS artwork_status, m.media_uid AS main_media_uid')
            ->join('artworks aw', 'aw.id = ea.artwork_id')
            ->join('media_assets m', 'm.id = aw.main_media_id', 'left')
            ->where('ea.exhibition_id', $id)
            ->orderBy('ea.display_order', 'ASC')
            ->get()
            ->getResultArray();
        return $row;
    }

    public function getBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        $b = $this->db->table('exhibitions')->select('id')->where('slug', trim($slug));
        if ($publishedOnly) {
            $b->where('is_published', 1);
        }
        $r = $b->get()->getRowArray();
        return $r ? $this->getById((int) $r['id']) : null;
    }

    public function create(array $input, int $actorId): array
    {
        $titleEn = trim((string) ($input['title_en'] ?? ''));
        if ($titleEn === '') throw new \InvalidArgumentException('Exhibition title_en is required.');
        $slug = $this->normalizeSlug((string) ($input['slug'] ?? $titleEn));
        if ($slug === '') throw new \InvalidArgumentException('Valid exhibition slug is required.');
        $code = strtoupper(trim((string) ($input['exhibition_code'] ?? ''))) ?: ('EXH-' . strtoupper(bin2hex(random_bytes(4))));
        $now = AuditService::utcNow();
        $row = [
            'exhibition_code'      => $code,
            'slug'                 => $slug,
            'title_en'             => $titleEn,
            'title_th'             => $this->strOrNull($input, 'title_th'),
            'lead_artist_id'       => ! empty($input['lead_artist_id']) ? (int) $input['lead_artist_id'] : null,
            'space_id'             => ! empty($input['space_id']) ? (int) $input['space_id'] : null,
            'venue'                => $this->strOrNull($input, 'venue'),
            'date_range_label'     => $this->strOrNull($input, 'date_range_label'),
            'start_date'           => $this->strOrNull($input, 'start_date'),
            'end_date'             => $this->strOrNull($input, 'end_date'),
            'description_en'       => $this->strOrNull($input, 'description_en'),
            'description_th'       => $this->strOrNull($input, 'description_th'),
            'cover_media_id'       => ! empty($input['cover_media_id']) ? (int) $input['cover_media_id'] : null,
            'is_published'         => array_key_exists('is_published', $input) ? $this->boolInt($input['is_published']) : 0,
            'currently_exhibiting' => $this->boolInt($input['currently_exhibiting'] ?? 0),
            'display_order'        => max(1, (int) ($input['display_order'] ?? 1)),
            'created_by'           => $actorId,
            'created_at'           => $now,
            'updated_by'           => null,
            'updated_at'           => null,
        ];
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start exhibition tx.');
        try {
            if ($this->db->table('exhibitions')->insert($row) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to insert exhibition ({$err['code']}): {$err['message']}");
            }
            $id = (int) $this->db->insertID();
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'exhibitions',
                'entity_type' => 'exhibitions', 'entity_id' => $code, 'action' => 'create', 'new_values' => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit exhibition.');
            }
            return $this->getById($id);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function update(int $id, array $input, int $actorId, ?string $expectedToken = null, bool $requireToken = true): array
    {
        $ownsTx = ($this->db->transDepth === 0);
        if ($ownsTx && ! $this->db->transBegin()) throw new \RuntimeException('Failed to start exhibition update tx.');
        try {
            $current = $this->db->query('SELECT * FROM exhibitions WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) throw new \RuntimeException('Exhibition not found.');
            $this->assertVersionToken($current, $expectedToken, $requireToken);

            $data = [];
            foreach (self::MUTABLE_FIELDS as $f) $data[$f] = $current[$f] ?? null;
            if (array_key_exists('title_en', $input)) {
                $t = trim((string) $input['title_en']);
                if ($t === '') throw new \InvalidArgumentException('title_en cannot be empty.');
                $data['title_en'] = $t;
            }
            if (array_key_exists('slug', $input)) $data['slug'] = $this->normalizeSlug((string) $input['slug']);
            foreach (['title_th', 'venue', 'date_range_label', 'start_date', 'end_date', 'description_en', 'description_th'] as $sf) {
                if (array_key_exists($sf, $input)) $data[$sf] = $this->strOrNull($input, $sf);
            }
            if (array_key_exists('lead_artist_id', $input)) $data['lead_artist_id'] = ! empty($input['lead_artist_id']) ? (int) $input['lead_artist_id'] : null;
            if (array_key_exists('space_id', $input)) $data['space_id'] = ! empty($input['space_id']) ? (int) $input['space_id'] : null;
            if (array_key_exists('is_published', $input)) $data['is_published'] = $this->boolInt($input['is_published']);
            if (array_key_exists('currently_exhibiting', $input)) $data['currently_exhibiting'] = $this->boolInt($input['currently_exhibiting']);
            if (array_key_exists('display_order', $input)) $data['display_order'] = max(1, (int) $input['display_order']);
            if (! empty($input['clear_cover_media_id'])) $data['cover_media_id'] = null;
            elseif (array_key_exists('cover_media_id', $input)) $data['cover_media_id'] = ! empty($input['cover_media_id']) ? (int) $input['cover_media_id'] : null;

            $diff = $this->audit->diffFields($current, $data, self::MUTABLE_FIELDS);
            if ($diff['new'] === []) {
                if ($ownsTx) $this->db->transCommit();
                return ['exhibition' => $this->getById($id), 'changed' => false];
            }
            $now = AuditService::utcNow();
            $this->db->table('exhibitions')->where('id', $id)->update($diff['new'] + ['updated_by' => $actorId, 'updated_at' => $now]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'exhibitions',
                'entity_type' => 'exhibitions', 'entity_id' => (string) $current['exhibition_code'],
                'action' => 'update', 'old_values' => $diff['old'], 'new_values' => $diff['new'],
            ]);
            if ($ownsTx && ($this->db->transStatus() === false || ! $this->db->transCommit())) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit exhibition update.');
            }
            return ['exhibition' => $this->getById($id), 'changed' => true];
        } catch (\Throwable $e) {
            if ($ownsTx) $this->db->transRollback();
            throw $e;
        }
    }

    public function setPublished(int $id, bool $publish, int $actorId): array
    {
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start exhibition publish tx.');
        try {
            $current = $this->db->query('SELECT * FROM exhibitions WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) throw new \RuntimeException('Exhibition not found.');
            $val = $publish ? 1 : 0;
            if ((int) $current['is_published'] !== $val) {
                $now = AuditService::utcNow();
                $this->db->table('exhibitions')->where('id', $id)->update(['is_published' => $val, 'updated_by' => $actorId, 'updated_at' => $now]);
                $this->audit->record($this->db, [
                    'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'exhibitions',
                    'entity_type' => 'exhibitions', 'entity_id' => (string) $current['exhibition_code'],
                    'action' => $publish ? 'publish' : 'unpublish',
                    'old_values' => ['is_published' => (int) $current['is_published']],
                    'new_values' => ['is_published' => $val],
                ]);
            }
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit exhibition publish.');
            }
            return $this->getById($id);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function linkArtwork(int $exhibitionId, int $artworkId, int $order, int $actorId): void
    {
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start linkArtwork tx.');
        try {
            $exists = $this->db->table('exhibition_artworks')->where(['exhibition_id' => $exhibitionId, 'artwork_id' => $artworkId])->get()->getRowArray();
            if (! $exists) {
                $now = AuditService::utcNow();
                $this->db->table('exhibition_artworks')->insert([
                    'exhibition_id' => $exhibitionId, 'artwork_id' => $artworkId, 'display_order' => max(1, $order),
                    'created_by' => $actorId, 'created_at' => $now,
                ]);
                $this->audit->record($this->db, [
                    'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'exhibitions',
                    'entity_type' => 'exhibition_artworks', 'entity_id' => "{$exhibitionId}:{$artworkId}",
                    'action' => 'link_artwork', 'new_values' => ['exhibition_id' => $exhibitionId, 'artwork_id' => $artworkId],
                ]);
            }
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit linkArtwork.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function unlinkArtwork(int $exhibitionId, int $artworkId, int $actorId): void
    {
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start unlinkArtwork tx.');
        try {
            $this->db->table('exhibition_artworks')->where(['exhibition_id' => $exhibitionId, 'artwork_id' => $artworkId])->delete();
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'exhibitions',
                'entity_type' => 'exhibition_artworks', 'entity_id' => "{$exhibitionId}:{$artworkId}", 'action' => 'unlink_artwork',
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit unlinkArtwork.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Synchronize linked artworks from multi-artwork checkbox array.
     *
     * @param list<int> $artworkIds
     */
    public function syncArtworks(int $exhibitionId, array $artworkIds, int $actorId): void
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $artworkIds), static fn ($v) => $v > 0)));
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start syncArtworks tx.');
        }
        try {
            $existingRows = $this->db->table('exhibition_artworks')->where('exhibition_id', $exhibitionId)->get()->getResultArray();
            $existingIds = array_map(static fn ($r) => (int) $r['artwork_id'], $existingRows);

            foreach (array_diff($existingIds, $cleanIds) as $rmId) {
                $this->db->table('exhibition_artworks')->where(['exhibition_id' => $exhibitionId, 'artwork_id' => (int) $rmId])->delete();
            }
            $now = AuditService::utcNow();
            foreach ($cleanIds as $idx => $awId) {
                if (in_array($awId, $existingIds, true)) {
                    $this->db->table('exhibition_artworks')
                        ->where(['exhibition_id' => $exhibitionId, 'artwork_id' => $awId])
                        ->update(['display_order' => $idx + 1]);
                } else {
                    $this->db->table('exhibition_artworks')->insert([
                        'exhibition_id' => $exhibitionId,
                        'artwork_id'    => $awId,
                        'display_order' => $idx + 1,
                        'created_by'    => $actorId,
                        'created_at'    => $now,
                    ]);
                }
            }
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'exhibitions',
                'entity_type' => 'exhibition_artworks', 'entity_id' => (string) $exhibitionId,
                'action' => 'sync_artworks', 'new_values' => ['artwork_ids' => $cleanIds],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit syncArtworks.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function attachCoverMedia(int $exhibitionId, UploadedFile $file, int $actorId, ?string $expectedToken = null): array
    {
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start cover upload tx.');
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];
            $this->update($exhibitionId, ['cover_media_id' => (int) $asset['id']], $actorId, $expectedToken, $expectedToken !== null);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) unlink($storedPath);
                throw new \RuntimeException('Failed to commit exhibition cover upload.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) unlink($storedPath);
            throw $e;
        }
    }
}

<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Spaces Domain Service (SG-CI4-P06B — Milestone 13).
 */
class SpaceService extends AbstractEntityService
{
    private const MUTABLE_FIELDS = [
        'space_no', 'slug', 'name_en', 'name_th', 'theme',
        'short_desc_en', 'short_desc_th', 'full_desc_en', 'full_desc_th',
        'location', 'address', 'opening_hours', 'contact_phone',
        'contact_email', 'line_handle', 'hero_media_id', 'display_order',
        'is_open', 'status',
    ];

    public function listAll(): array
    {
        return $this->db->table('spaces s')
            ->select('s.*, m.media_uid AS hero_media_uid')
            ->join('media_assets m', 'm.id = s.hero_media_id', 'left')
            ->orderBy('s.display_order', 'ASC')
            ->orderBy('s.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getPublished(): array
    {
        return $this->db->table('spaces s')
            ->select('s.*, m.media_uid AS hero_media_uid')
            ->select('(SELECT asset.media_uid FROM space_media sm
                JOIN media_assets asset ON asset.id = sm.media_id
                WHERE sm.space_id = s.id ORDER BY sm.display_order, sm.id LIMIT 1) AS first_gallery_uid', false)
            ->join('media_assets m', 'm.id = s.hero_media_id', 'left')
            ->where('s.status', 'published')
            ->orderBy('s.display_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getById(int $id): ?array
    {
        $row = $this->db->table('spaces s')
            ->select('s.*, m.media_uid AS hero_media_uid')
            ->join('media_assets m', 'm.id = s.hero_media_id', 'left')
            ->where('s.id', $id)
            ->get()
            ->getRowArray();
        if (! $row) return null;
        $row['version_token'] = self::versionToken($row);
        $row['media'] = $this->db->table('space_media sm')
            ->select('sm.*, m.media_uid, m.mime_type')
            ->join('media_assets m', 'm.id = sm.media_id')
            ->where('sm.space_id', $id)
            ->orderBy('sm.display_order', 'ASC')
            ->get()
            ->getResultArray();
        return $row;
    }

    public function getBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        $target = trim($slug);
        if ($target === 'sansai-art-space') {
            $target = 'sansai';
        }
        $b = $this->db->table('spaces s')
            ->select('s.*, m.media_uid AS hero_media_uid')
            ->join('media_assets m', 'm.id = s.hero_media_id', 'left')
            ->groupStart()
                ->where('s.slug', $target)
                ->orWhere('s.space_code', $target)
            ->groupEnd();
        if ($publishedOnly) $b->where('s.status', 'published');
        $row = $b->get()->getRowArray();
        return $row ? $this->getById((int) $row['id']) : null;
    }

    public function create(array $input, int $actorId): array
    {
        $nameEn = trim((string) ($input['name_en'] ?? ''));
        if ($nameEn === '') throw new \InvalidArgumentException('Space name_en is required.');
        $slug = $this->normalizeSlug((string) ($input['slug'] ?? $nameEn));
        if ($slug === '') throw new \InvalidArgumentException('Valid space slug is required.');
        $code = strtoupper(trim((string) ($input['space_code'] ?? ''))) ?: ('SPC-' . strtoupper(bin2hex(random_bytes(4))));
        $rawStatus = (string) ($input['status'] ?? 'draft');
        $statusVal = in_array($rawStatus, ['draft', 'published'], true) ? $rawStatus : 'draft';
        $now = AuditService::utcNow();
        $row = [
            'space_code'    => $code,
            'space_no'      => $this->strOrNull($input, 'space_no'),
            'slug'          => $slug,
            'name_en'       => $nameEn,
            'name_th'       => $this->strOrNull($input, 'name_th'),
            'theme'         => $this->strOrNull($input, 'theme'),
            'short_desc_en' => $this->strOrNull($input, 'short_desc_en'),
            'short_desc_th' => $this->strOrNull($input, 'short_desc_th'),
            'full_desc_en'  => $this->strOrNull($input, 'full_desc_en'),
            'full_desc_th'  => $this->strOrNull($input, 'full_desc_th'),
            'location'      => $this->strOrNull($input, 'location'),
            'address'       => $this->strOrNull($input, 'address'),
            'opening_hours' => $this->strOrNull($input, 'opening_hours'),
            'contact_phone' => $this->strOrNull($input, 'contact_phone'),
            'contact_email' => $this->strOrNull($input, 'contact_email'),
            'line_handle'   => $this->strOrNull($input, 'line_handle'),
            'hero_media_id' => ! empty($input['hero_media_id']) ? (int) $input['hero_media_id'] : null,
            'display_order' => max(1, (int) ($input['display_order'] ?? 1)),
            'is_open'       => array_key_exists('is_open', $input) ? $this->boolInt($input['is_open']) : 1,
            'status'        => $statusVal,
            'is_default'    => 0,
            'created_by'    => $actorId,
            'created_at'    => $now,
            'updated_by'    => null,
            'updated_at'    => null,
        ];
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start space create tx.');
        try {
            if ($this->db->table('spaces')->insert($row) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to insert space ({$err['code']}): {$err['message']}");
            }
            $id = (int) $this->db->insertID();
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'spaces',
                'entity_type' => 'spaces', 'entity_id' => $code, 'action' => 'create', 'new_values' => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit space.');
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
        if ($ownsTx && ! $this->db->transBegin()) throw new \RuntimeException('Failed to start space update tx.');
        try {
            $current = $this->db->query('SELECT * FROM spaces WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) throw new \RuntimeException('Space not found.');
            $this->assertVersionToken($current, $expectedToken, $requireToken);

            $data = [];
            foreach (self::MUTABLE_FIELDS as $f) $data[$f] = $current[$f] ?? null;
            if (array_key_exists('name_en', $input)) {
                $n = trim((string) $input['name_en']);
                if ($n === '') throw new \InvalidArgumentException('Space name_en cannot be empty.');
                $data['name_en'] = $n;
            }
            if (array_key_exists('slug', $input)) $data['slug'] = $this->normalizeSlug((string) $input['slug']);
            foreach (['space_no', 'name_th', 'theme', 'short_desc_en', 'short_desc_th', 'full_desc_en', 'full_desc_th', 'location', 'address', 'opening_hours', 'contact_phone', 'contact_email', 'line_handle'] as $sf) {
                if (array_key_exists($sf, $input)) $data[$sf] = $this->strOrNull($input, $sf);
            }
            if (array_key_exists('is_open', $input)) $data['is_open'] = $this->boolInt($input['is_open']);
            if (array_key_exists('display_order', $input)) $data['display_order'] = max(1, (int) $input['display_order']);
            if (array_key_exists('status', $input) && in_array((string) $input['status'], ['draft', 'published'], true)) $data['status'] = (string) $input['status'];
            if (! empty($input['clear_hero_media_id'])) $data['hero_media_id'] = null;
            elseif (array_key_exists('hero_media_id', $input)) $data['hero_media_id'] = ! empty($input['hero_media_id']) ? (int) $input['hero_media_id'] : null;

            $diff = $this->audit->diffFields($current, $data, self::MUTABLE_FIELDS);
            if ($diff['new'] === []) {
                if ($ownsTx) $this->db->transCommit();
                return ['space' => $this->getById($id), 'changed' => false];
            }
            $now = AuditService::utcNow();
            $this->db->table('spaces')->where('id', $id)->update($diff['new'] + ['updated_by' => $actorId, 'updated_at' => $now]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'spaces',
                'entity_type' => 'spaces', 'entity_id' => (string) $current['space_code'],
                'action' => 'update', 'old_values' => $diff['old'], 'new_values' => $diff['new'],
            ]);
            if ($ownsTx && ($this->db->transStatus() === false || ! $this->db->transCommit())) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit space update.');
            }
            return ['space' => $this->getById($id), 'changed' => true];
        } catch (\Throwable $e) {
            if ($ownsTx) $this->db->transRollback();
            throw $e;
        }
    }

    public function attachHeroMedia(int $spaceId, UploadedFile $file, int $actorId, ?string $expectedToken = null): array
    {
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start space hero upload tx.');
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];
            $this->update($spaceId, ['hero_media_id' => (int) $asset['id']], $actorId, $expectedToken, $expectedToken !== null);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) unlink($storedPath);
                throw new \RuntimeException('Failed to commit space hero upload.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) unlink($storedPath);
            throw $e;
        }
    }

    public function addGalleryMedia(int $spaceId, UploadedFile $file, int $actorId): array
    {
        $space = $this->db->table('spaces')->where('id', $spaceId)->get()->getRowArray();
        if (! $space) {
            throw new \RuntimeException('Space not found.');
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start space gallery upload tx.');
        }
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];
            $maxOrder = (int) ($this->db->table('space_media')->selectMax('display_order')->where('space_id', $spaceId)->get()->getRowArray()['display_order'] ?? 0);
            $now = AuditService::utcNow();
            $this->db->table('space_media')->insert([
                'space_id'      => $spaceId,
                'media_id'      => (int) $asset['id'],
                'display_order' => $maxOrder + 1,
                'created_by'    => $actorId,
                'created_at'    => $now,
            ]);
            $smId = (int) $this->db->insertID();
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'spaces',
                'entity_type' => 'space_media',
                'entity_id'   => (string) $smId,
                'action'      => 'create',
                'new_values'  => ['space_id' => $spaceId, 'media_id' => (int) $asset['id'], 'display_order' => $maxOrder + 1],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) unlink($storedPath);
                throw new \RuntimeException('Failed to commit space gallery upload.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) unlink($storedPath);
            throw $e;
        }
    }

    public function deleteGalleryMedia(int $spaceId, int $spaceMediaId, int $actorId): void
    {
        $row = $this->db->table('space_media')->where(['id' => $spaceMediaId, 'space_id' => $spaceId])->get()->getRowArray();
        if (! $row) {
            throw new \RuntimeException('Space gallery image not found or does not belong to this space.');
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start space gallery delete tx.');
        }
        try {
            $this->db->table('space_media')->where(['id' => $spaceMediaId, 'space_id' => $spaceId])->delete();
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'spaces',
                'entity_type' => 'space_media',
                'entity_id'   => (string) $spaceMediaId,
                'action'      => 'delete',
                'old_values'  => ['space_id' => $spaceId, 'media_id' => (int) $row['media_id']],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit space gallery delete.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * @param list<int> $orderedIds
     */
    public function reorderGalleryMedia(int $spaceId, array $orderedIds, int $actorId): void
    {
        $existing = $this->db->table('space_media')->where('space_id', $spaceId)->get()->getResultArray();
        $validIds = array_map(static fn ($r) => (int) $r['id'], $existing);
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $orderedIds), static fn ($v) => $v > 0)));
        if (count($cleanIds) !== count($orderedIds)) {
            throw new \InvalidArgumentException('Duplicate or invalid gallery image IDs in reorder request.');
        }
        foreach ($cleanIds as $cid) {
            if (! in_array($cid, $validIds, true)) {
                throw new \InvalidArgumentException('Gallery image does not belong to this space.');
            }
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start reorder tx.');
        }
        try {
            foreach ($cleanIds as $idx => $cid) {
                $this->db->table('space_media')->where(['id' => $cid, 'space_id' => $spaceId])->update(['display_order' => $idx + 1]);
            }
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'spaces',
                'entity_type' => 'space_media',
                'entity_id'   => (string) $spaceId,
                'action'      => 'reorder',
                'new_values'  => ['order' => $cleanIds],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit gallery reorder.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Website Content Sections Service (SG-CI4-P06B — Milestone 13 / Batch A #4 Parity).
 */
class ContentSectionService extends AbstractEntityService
{
    public const PAGE_KEYS = [
        'home'     => 'Home',
        'spaces'   => 'Spaces',
        'sansai'   => 'Sansai Art Space',
        'artists'  => 'Artists',
        'shop'     => 'Shop',
        'events'   => 'Exhibitions & Events',
        'journal'  => 'Journal',
        'contact'  => 'Contact',
    ];

    private const MUTABLE_FIELDS = [
        'section_key', 'page_key', 'label', 'eyebrow_en', 'eyebrow_th',
        'title_en', 'title_th', 'body_en', 'body_th', 'hero_media_id',
        'display_order', 'status',
    ];

    public function listAll(): array
    {
        return $this->db->table('website_content_sections c')
            ->select('c.*, m.media_uid AS hero_media_uid')
            ->join('media_assets m', 'm.id = c.hero_media_id', 'left')
            ->orderBy('c.page_key', 'ASC')
            ->orderBy('c.display_order', 'ASC')
            ->orderBy('c.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getPublishedForPage(string $pageKey): array
    {
        return $this->db->table('website_content_sections c')
            ->select('c.*, m.media_uid AS hero_media_uid')
            ->join('media_assets m', 'm.id = c.hero_media_id', 'left')
            ->where(['c.page_key' => trim($pageKey), 'c.status' => 'published'])
            ->orderBy('c.display_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getById(int $id): ?array
    {
        $row = $this->db->table('website_content_sections c')
            ->select('c.*, m.media_uid AS hero_media_uid')
            ->join('media_assets m', 'm.id = c.hero_media_id', 'left')
            ->where('c.id', $id)
            ->get()
            ->getRowArray();
        if (! $row) return null;
        $row['version_token'] = self::versionToken($row);
        return $row;
    }

    public function create(array $input, int $actorId): array
    {
        $sectionKey = trim((string) preg_replace('/[^a-z0-9_-]+/', '_', strtolower(trim((string) ($input['section_key'] ?? '')))), '_-');
        $pageKey    = $this->normalizeSlug((string) ($input['page_key'] ?? 'home'));
        $label      = trim((string) ($input['label'] ?? ''));
        if ($sectionKey === '' || $pageKey === '' || $label === '') {
            throw new \InvalidArgumentException('section_key, page_key, and label are required.');
        }
        $titleEn = trim((string) ($input['title_en'] ?? ''));
        if ($titleEn === '') {
            $titleEn = $label;
        }
        $rawStatus = (string) ($input['status'] ?? 'draft');
        $statusVal = in_array($rawStatus, ['draft', 'published'], true) ? $rawStatus : 'draft';
        $code = strtoupper(trim((string) ($input['section_code'] ?? ''))) ?: ('SEC-' . strtoupper(bin2hex(random_bytes(4))));
        $now = AuditService::utcNow();
        $row = [
            'section_code'  => $code,
            'section_key'   => $sectionKey,
            'page_key'      => $pageKey,
            'label'         => $label,
            'eyebrow_en'    => $this->strOrNull($input, 'eyebrow_en'),
            'eyebrow_th'    => $this->strOrNull($input, 'eyebrow_th'),
            'title_en'      => $titleEn,
            'title_th'      => $this->strOrNull($input, 'title_th'),
            'body_en'       => $this->strOrNull($input, 'body_en'),
            'body_th'       => $this->strOrNull($input, 'body_th'),
            'hero_media_id' => ! empty($input['hero_media_id']) ? (int) $input['hero_media_id'] : null,
            'display_order' => max(1, (int) ($input['display_order'] ?? 1)),
            'status'        => $statusVal,
            'is_default'    => 0,
            'created_by'    => $actorId,
            'created_at'    => $now,
            'updated_by'    => null,
            'updated_at'    => null,
        ];
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start content tx.');
        try {
            if ($this->db->table('website_content_sections')->insert($row) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to insert content section ({$err['code']}): {$err['message']}");
            }
            $id = (int) $this->db->insertID();
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'content',
                'entity_type' => 'website_content_sections', 'entity_id' => $code, 'action' => 'create', 'new_values' => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit content section.');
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
        if ($ownsTx && ! $this->db->transBegin()) throw new \RuntimeException('Failed to start content update tx.');
        try {
            $current = $this->db->query('SELECT * FROM website_content_sections WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) throw new \RuntimeException('Content section not found.');
            $this->assertVersionToken($current, $expectedToken, $requireToken);

            $data = [];
            foreach (self::MUTABLE_FIELDS as $f) $data[$f] = $current[$f] ?? null;
            if (array_key_exists('section_key', $input)) {
                $data['section_key'] = trim((string) preg_replace('/[^a-z0-9_-]+/', '_', strtolower(trim((string) $input['section_key']))), '_-');
            }
            if (array_key_exists('page_key', $input)) {
                $data['page_key'] = $this->normalizeSlug((string) $input['page_key']);
            }
            if (array_key_exists('label', $input)) {
                $l = trim((string) $input['label']);
                if ($l === '') throw new \InvalidArgumentException('label cannot be empty.');
                $data['label'] = $l;
            }
            if (array_key_exists('title_en', $input)) {
                $te = trim((string) $input['title_en']);
                if ($te === '') throw new \InvalidArgumentException('title_en cannot be empty.');
                $data['title_en'] = $te;
            }
            foreach (['eyebrow_en', 'eyebrow_th', 'title_th', 'body_en', 'body_th'] as $sf) {
                if (array_key_exists($sf, $input)) $data[$sf] = $this->strOrNull($input, $sf);
            }
            if (array_key_exists('display_order', $input)) $data['display_order'] = max(1, (int) $input['display_order']);
            if (array_key_exists('status', $input) && in_array((string) $input['status'], ['draft', 'published'], true)) $data['status'] = (string) $input['status'];
            if (! empty($input['clear_hero_media_id'])) {
                $data['hero_media_id'] = null;
            } elseif (array_key_exists('hero_media_id', $input)) {
                $data['hero_media_id'] = ! empty($input['hero_media_id']) ? (int) $input['hero_media_id'] : null;
            }

            $diff = $this->audit->diffFields($current, $data, self::MUTABLE_FIELDS);
            if ($diff['new'] === []) {
                if ($ownsTx) $this->db->transCommit();
                return ['section' => $this->getById($id), 'changed' => false];
            }
            $now = AuditService::utcNow();
            $this->db->table('website_content_sections')->where('id', $id)->update($diff['new'] + ['updated_by' => $actorId, 'updated_at' => $now]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'content',
                'entity_type' => 'website_content_sections', 'entity_id' => (string) $current['section_code'],
                'action' => 'update', 'old_values' => $diff['old'], 'new_values' => $diff['new'],
            ]);
            if ($ownsTx && ($this->db->transStatus() === false || ! $this->db->transCommit())) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit content update.');
            }
            return ['section' => $this->getById($id), 'changed' => true];
        } catch (\Throwable $e) {
            if ($ownsTx) $this->db->transRollback();
            throw $e;
        }
    }

    public function attachHeroMedia(int $sectionId, UploadedFile $file, int $actorId, ?string $expectedToken = null): array
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start content hero upload tx.');
        }
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];
            $this->update($sectionId, ['hero_media_id' => (int) $asset['id']], $actorId, $expectedToken, $expectedToken !== null);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) unlink($storedPath);
                throw new \RuntimeException('Failed to commit content hero upload.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) unlink($storedPath);
            throw $e;
        }
    }
}

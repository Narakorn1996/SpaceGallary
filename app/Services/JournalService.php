<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Journal Articles Domain Service (SG-CI4-P06B).
 */
class JournalService extends AbstractEntityService
{
    private const MUTABLE_FIELDS = [
        'slug', 'pillar', 'title_en', 'title_th', 'excerpt_en', 'excerpt_th',
        'content_en', 'content_th', 'cover_media_id', 'og_media_id',
        'video_url', 'video_title', 'status', 'is_featured', 'display_order', 'published_at',
    ];

    public function listAll(): array
    {
        return $this->db->table('journal_articles j')
            ->select('j.*, m.media_uid AS cover_media_uid')
            ->join('media_assets m', 'm.id = j.cover_media_id', 'left')
            ->orderBy('j.display_order', 'ASC')
            ->orderBy('j.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getPublished(): array
    {
        return $this->db->table('journal_articles j')
            ->select('j.*, m.media_uid AS cover_media_uid')
            ->join('media_assets m', 'm.id = j.cover_media_id', 'left')
            ->where('j.status', 'published')
            ->orderBy('j.display_order', 'ASC')
            ->orderBy('j.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        $b = $this->db->table('journal_articles j')
            ->select('j.*, m.media_uid AS cover_media_uid')
            ->join('media_assets m', 'm.id = j.cover_media_id', 'left')
            ->where('j.slug', trim($slug));
        if ($publishedOnly) $b->where('j.status', 'published');
        $row = $b->get()->getRowArray();
        return $row ? $this->getById((int) $row['id']) : null;
    }

    public function getById(int $id): ?array
    {
        $row = $this->db->table('journal_articles j')
            ->select('j.*, m.media_uid AS cover_media_uid')
            ->join('media_assets m', 'm.id = j.cover_media_id', 'left')
            ->where('j.id', $id)
            ->get()
            ->getRowArray();
        if (! $row) return null;
        $row['version_token'] = self::versionToken($row);
        $row['images'] = $this->db->table('journal_images ji')
            ->select('ji.*, m.media_uid, m.mime_type')
            ->join('media_assets m', 'm.id = ji.media_id')
            ->where('ji.article_id', $id)
            ->orderBy('ji.display_order', 'ASC')
            ->get()
            ->getResultArray();
        return $row;
    }

    public function create(array $input, int $actorId): array
    {
        $titleEn = trim((string) ($input['title_en'] ?? ''));
        if ($titleEn === '') throw new \InvalidArgumentException('Journal title_en is required.');
        $slug = $this->normalizeSlug((string) ($input['slug'] ?? $titleEn));
        if ($slug === '') throw new \InvalidArgumentException('Valid journal slug is required.');
        $code = strtoupper(trim((string) ($input['article_code'] ?? ''))) ?: ('JRN-' . strtoupper(bin2hex(random_bytes(4))));

        $videoUrl = $this->strOrNull($input, 'video_url');
        if ($videoUrl !== null) $videoUrl = ArtistService::parseVideoUrl($videoUrl)['source_url'];

        $rawStatus = (string) ($input['status'] ?? 'draft');
        $status = in_array($rawStatus, ['draft', 'published', 'archived'], true) ? $rawStatus : 'draft';
        $rawPillar = (string) ($input['pillar'] ?? 'art');
        $pillarVal = in_array($rawPillar, ['art', 'wine', 'policy', 'way_of_life', 'health'], true) ? $rawPillar : 'art';
        $now = AuditService::utcNow();
        $row = [
            'article_code'   => $code,
            'slug'           => $slug,
            'pillar'         => $pillarVal,
            'title_en'       => $titleEn,
            'title_th'       => $this->strOrNull($input, 'title_th'),
            'excerpt_en'     => $this->strOrNull($input, 'excerpt_en'),
            'excerpt_th'     => $this->strOrNull($input, 'excerpt_th'),
            'content_en'     => $this->strOrNull($input, 'content_en'),
            'content_th'     => $this->strOrNull($input, 'content_th'),
            'cover_media_id' => ! empty($input['cover_media_id']) ? (int) $input['cover_media_id'] : null,
            'og_media_id'    => ! empty($input['og_media_id']) ? (int) $input['og_media_id'] : null,
            'video_url'      => $videoUrl,
            'video_title'    => $this->strOrNull($input, 'video_title'),
            'status'         => $status,
            'is_featured'    => $this->boolInt($input['is_featured'] ?? 0),
            'display_order'  => max(1, (int) ($input['display_order'] ?? 1)),
            'published_at'   => $status === 'published' ? $now : null,
            'created_by'     => $actorId,
            'created_at'     => $now,
            'updated_by'     => null,
            'updated_at'     => null,
        ];
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start journal create tx.');
        try {
            if ($this->db->table('journal_articles')->insert($row) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to insert journal ({$err['code']}): {$err['message']}");
            }
            $id = (int) $this->db->insertID();
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'journal',
                'entity_type' => 'journal_articles', 'entity_id' => $code, 'action' => 'create', 'new_values' => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit journal.');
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
        if ($ownsTx && ! $this->db->transBegin()) throw new \RuntimeException('Failed to start journal update tx.');
        try {
            $current = $this->db->query('SELECT * FROM journal_articles WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) throw new \RuntimeException('Journal article not found.');
            $this->assertVersionToken($current, $expectedToken, $requireToken);

            $data = [];
            foreach (self::MUTABLE_FIELDS as $f) $data[$f] = $current[$f] ?? null;
            if (array_key_exists('title_en', $input)) {
                $t = trim((string) $input['title_en']);
                if ($t === '') throw new \InvalidArgumentException('title_en cannot be empty.');
                $data['title_en'] = $t;
            }
            if (array_key_exists('slug', $input)) $data['slug'] = $this->normalizeSlug((string) $input['slug']);
            if (array_key_exists('pillar', $input) && in_array($input['pillar'], ['art', 'wine', 'policy', 'way_of_life', 'health'], true)) $data['pillar'] = $input['pillar'];
            foreach (['title_th', 'excerpt_en', 'excerpt_th', 'content_en', 'content_th', 'video_title'] as $sf) {
                if (array_key_exists($sf, $input)) $data[$sf] = $this->strOrNull($input, $sf);
            }
            if (array_key_exists('video_url', $input)) {
                $vu = $this->strOrNull($input, 'video_url');
                $data['video_url'] = $vu !== null ? ArtistService::parseVideoUrl($vu)['source_url'] : null;
            }
            if (array_key_exists('status', $input) && in_array($input['status'], ['draft', 'published', 'archived'], true)) {
                $data['status'] = $input['status'];
                if ($data['status'] === 'published' && empty($data['published_at'])) {
                    $data['published_at'] = AuditService::utcNow();
                }
            }
            if (array_key_exists('is_featured', $input)) $data['is_featured'] = $this->boolInt($input['is_featured']);
            if (array_key_exists('display_order', $input)) $data['display_order'] = max(1, (int) $input['display_order']);
            if (! empty($input['clear_cover_media_id'])) $data['cover_media_id'] = null;
            elseif (array_key_exists('cover_media_id', $input)) $data['cover_media_id'] = ! empty($input['cover_media_id']) ? (int) $input['cover_media_id'] : null;

            $diff = $this->audit->diffFields($current, $data, self::MUTABLE_FIELDS);
            if ($diff['new'] === []) {
                if ($ownsTx) $this->db->transCommit();
                return ['article' => $this->getById($id), 'changed' => false];
            }
            $now = AuditService::utcNow();
            $this->db->table('journal_articles')->where('id', $id)->update($diff['new'] + ['updated_by' => $actorId, 'updated_at' => $now]);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'journal',
                'entity_type' => 'journal_articles', 'entity_id' => (string) $current['article_code'],
                'action' => 'update', 'old_values' => $diff['old'], 'new_values' => $diff['new'],
            ]);
            if ($ownsTx && ($this->db->transStatus() === false || ! $this->db->transCommit())) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit journal update.');
            }
            return ['article' => $this->getById($id), 'changed' => true];
        } catch (\Throwable $e) {
            if ($ownsTx) $this->db->transRollback();
            throw $e;
        }
    }

    public function attachCoverMedia(int $articleId, UploadedFile $file, int $actorId, ?string $expectedToken = null): array
    {
        if (! $this->db->transBegin()) throw new \RuntimeException('Failed to start journal cover tx.');
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];
            $this->update($articleId, ['cover_media_id' => (int) $asset['id']], $actorId, $expectedToken, $expectedToken !== null);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) unlink($storedPath);
                throw new \RuntimeException('Failed to commit journal cover upload.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) unlink($storedPath);
            throw $e;
        }
    }
}

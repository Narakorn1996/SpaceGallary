<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Journal Articles Domain Service (SG-CI4-P06B + Batch B #8 parity).
 */
class JournalService extends AbstractEntityService
{
    public const PILLAR_LABELS = [
        'art'         => 'Art',
        'wine'        => 'Wine',
        'policy'      => 'Public Policy',
        'way_of_life' => 'Way of Life',
        'health'      => 'Health',
    ];

    private const MUTABLE_FIELDS = [
        'slug', 'pillar', 'title_en', 'title_th', 'author_name', 'artist_id', 'exhibition_id',
        'excerpt_en', 'excerpt_th', 'content_en', 'content_th',
        'cover_media_id', 'cover_alt', 'image_credit', 'og_media_id',
        'video_url', 'video_title', 'video_desc', 'social_caption',
        'seo_title', 'og_title', 'meta_description', 'og_description',
        'status', 'is_featured', 'display_order', 'published_at',
    ];

    private const NULLABLE_STR_FIELDS = [
        'title_th', 'author_name', 'excerpt_en', 'excerpt_th', 'content_en', 'content_th',
        'cover_alt', 'image_credit', 'video_title', 'video_desc', 'social_caption',
        'seo_title', 'og_title', 'meta_description', 'og_description',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function listAll(string $search = '', string $pillar = 'all', string $status = 'all'): array
    {
        $b = $this->db->table('journal_articles j')
            ->select('j.*, m.media_uid AS cover_media_uid')
            ->join('media_assets m', 'm.id = j.cover_media_id', 'left');

        $pillar = trim($pillar);
        if ($pillar !== '' && $pillar !== 'all' && isset(self::PILLAR_LABELS[$pillar])) {
            $b->where('j.pillar', $pillar);
        }

        $status = trim($status);
        if ($status !== '' && $status !== 'all' && in_array($status, ['draft', 'published', 'archived'], true)) {
            $b->where('j.status', $status);
        }

        $search = trim($search);
        if ($search !== '') {
            $b->groupStart()
                ->like('j.title_en', $search)
                ->orLike('j.title_th', $search)
                ->orLike('j.slug', $search)
                ->orLike('j.article_code', $search)
            ->groupEnd();
        }

        return $b->orderBy('j.display_order', 'ASC')
            ->orderBy('j.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * @return list<array<string, mixed>>
     */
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

    /**
     * @return array<string, mixed>|null
     */
    public function getBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        $b = $this->db->table('journal_articles j')
            ->select('j.*, m.media_uid AS cover_media_uid')
            ->join('media_assets m', 'm.id = j.cover_media_id', 'left')
            ->where('j.slug', trim($slug));
        if ($publishedOnly) {
            $b->where('j.status', 'published');
        }
        $row = $b->get()->getRowArray();
        return $row ? $this->getById((int) $row['id']) : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $row = $this->db->table('journal_articles j')
            ->select('j.*, m.media_uid AS cover_media_uid')
            ->join('media_assets m', 'm.id = j.cover_media_id', 'left')
            ->where('j.id', $id)
            ->get()
            ->getRowArray();
        if (! $row) {
            return null;
        }
        $row['version_token'] = self::versionToken($row);
        $row['images'] = $this->db->table('journal_images ji')
            ->select('ji.*, m.media_uid, m.mime_type, m.original_filename')
            ->join('media_assets m', 'm.id = ji.media_id')
            ->where('ji.article_id', $id)
            ->orderBy('ji.display_order', 'ASC')
            ->orderBy('ji.id', 'ASC')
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
        if ($titleEn === '') {
            throw new \InvalidArgumentException('Journal title_en is required.');
        }
        $slug = $this->normalizeSlug((string) ($input['slug'] ?? '') ?: $titleEn);
        if ($slug === '') {
            throw new \InvalidArgumentException('Valid journal slug is required.');
        }
        $code = strtoupper(trim((string) ($input['article_code'] ?? ''))) ?: ('JRN-' . strtoupper(bin2hex(random_bytes(4))));

        $videoUrl = $this->strOrNull($input, 'video_url');
        if ($videoUrl !== null) {
            $videoUrl = self::parseVideoUrl($videoUrl)['source_url'];
        }

        $rawStatus = (string) ($input['status'] ?? 'draft');
        $status = in_array($rawStatus, ['draft', 'published', 'archived'], true) ? $rawStatus : 'draft';
        $rawPillar = (string) ($input['pillar'] ?? 'art');
        $pillarVal = isset(self::PILLAR_LABELS[$rawPillar]) ? $rawPillar : 'art';
        $now = AuditService::utcNow();

        $publishedAt = $this->normalizePublishedAt($input['published_at'] ?? null, null);
        if ($publishedAt === null && $status === 'published') {
            $publishedAt = $now;
        }

        $row = [
            'article_code'     => $code,
            'slug'             => $slug,
            'pillar'           => $pillarVal,
            'title_en'         => $titleEn,
            'title_th'         => $this->strOrNull($input, 'title_th'),
            'author_name'      => $this->strOrNull($input, 'author_name'),
            'artist_id'        => ! empty($input['artist_id']) ? (int) $input['artist_id'] : null,
            'exhibition_id'    => ! empty($input['exhibition_id']) ? (int) $input['exhibition_id'] : null,
            'excerpt_en'       => $this->strOrNull($input, 'excerpt_en'),
            'excerpt_th'       => $this->strOrNull($input, 'excerpt_th'),
            'content_en'       => $this->strOrNull($input, 'content_en'),
            'content_th'       => $this->strOrNull($input, 'content_th'),
            'cover_media_id'   => ! empty($input['cover_media_id']) ? (int) $input['cover_media_id'] : null,
            'cover_alt'        => $this->strOrNull($input, 'cover_alt'),
            'image_credit'     => $this->strOrNull($input, 'image_credit'),
            'og_media_id'      => ! empty($input['og_media_id']) ? (int) $input['og_media_id'] : null,
            'video_url'        => $videoUrl,
            'video_title'      => $this->strOrNull($input, 'video_title'),
            'video_desc'       => $this->strOrNull($input, 'video_desc'),
            'social_caption'   => $this->strOrNull($input, 'social_caption'),
            'seo_title'        => $this->strOrNull($input, 'seo_title'),
            'og_title'         => $this->strOrNull($input, 'og_title'),
            'meta_description' => $this->strOrNull($input, 'meta_description'),
            'og_description'   => $this->strOrNull($input, 'og_description'),
            'status'           => $status,
            'is_featured'      => $this->boolInt($input['is_featured'] ?? 0),
            'display_order'    => max(1, (int) ($input['display_order'] ?? 1)),
            'published_at'     => $publishedAt,
            'created_by'       => $actorId,
            'created_at'       => $now,
            'updated_by'       => null,
            'updated_at'       => null,
        ];

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal create tx.');
        }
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

    /**
     * @param array<string, mixed> $input
     * @return array{article: array<string, mixed>, changed: bool}
     */
    public function update(int $id, array $input, int $actorId, ?string $expectedToken = null, bool $requireToken = true): array
    {
        $ownsTx = ($this->db->transDepth === 0);
        if ($ownsTx && ! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal update tx.');
        }
        try {
            $current = $this->db->query('SELECT * FROM journal_articles WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) {
                throw new \RuntimeException('Journal article not found.');
            }
            $this->assertVersionToken($current, $expectedToken, $requireToken);

            $data = [];
            foreach (self::MUTABLE_FIELDS as $f) {
                $data[$f] = $current[$f] ?? null;
            }
            if (array_key_exists('title_en', $input)) {
                $t = trim((string) $input['title_en']);
                if ($t === '') {
                    throw new \InvalidArgumentException('title_en cannot be empty.');
                }
                $data['title_en'] = $t;
            }
            if (array_key_exists('slug', $input)) {
                $s = $this->normalizeSlug((string) $input['slug']);
                if ($s === '') {
                    throw new \InvalidArgumentException('Valid journal slug is required.');
                }
                $data['slug'] = $s;
            }
            if (array_key_exists('pillar', $input) && isset(self::PILLAR_LABELS[(string) $input['pillar']])) {
                $data['pillar'] = (string) $input['pillar'];
            }
            foreach (self::NULLABLE_STR_FIELDS as $sf) {
                if (array_key_exists($sf, $input)) {
                    $data[$sf] = $this->strOrNull($input, $sf);
                }
            }
            if (array_key_exists('artist_id', $input)) {
                $data['artist_id'] = ! empty($input['artist_id']) ? (int) $input['artist_id'] : null;
            }
            if (array_key_exists('exhibition_id', $input)) {
                $data['exhibition_id'] = ! empty($input['exhibition_id']) ? (int) $input['exhibition_id'] : null;
            }
            if (! empty($input['clear_video_url'])) {
                $data['video_url'] = null;
                $data['video_title'] = null;
                $data['video_desc'] = null;
            } elseif (array_key_exists('video_url', $input)) {
                $vu = $this->strOrNull($input, 'video_url');
                $data['video_url'] = $vu !== null ? self::parseVideoUrl($vu)['source_url'] : null;
            }
            if (array_key_exists('published_at', $input)) {
                $data['published_at'] = $this->normalizePublishedAt($input['published_at'], $current['published_at'] ?? null);
            }
            if (array_key_exists('status', $input) && in_array($input['status'], ['draft', 'published', 'archived'], true)) {
                $data['status'] = $input['status'];
                if ($data['status'] === 'published' && empty($data['published_at'])) {
                    $data['published_at'] = AuditService::utcNow();
                }
            }
            if (array_key_exists('is_featured', $input)) {
                $data['is_featured'] = $this->boolInt($input['is_featured']);
            }
            if (array_key_exists('display_order', $input)) {
                $data['display_order'] = max(1, (int) $input['display_order']);
            }
            if (! empty($input['clear_cover_media_id'])) {
                $data['cover_media_id'] = null;
            } elseif (array_key_exists('cover_media_id', $input)) {
                $data['cover_media_id'] = ! empty($input['cover_media_id']) ? (int) $input['cover_media_id'] : null;
            }

            $diff = $this->audit->diffFields($current, $data, self::MUTABLE_FIELDS);
            if ($diff['new'] === []) {
                if ($ownsTx) {
                    $this->db->transCommit();
                }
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
            if ($ownsTx) {
                $this->db->transRollback();
            }
            throw $e;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function archive(int $id, int $actorId): array
    {
        $res = $this->update($id, ['status' => 'archived'], $actorId, null, false);
        return $res['article'];
    }

    public function attachCoverMedia(int $articleId, UploadedFile $file, int $actorId, ?string $expectedToken = null): array
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal cover tx.');
        }
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];
            $this->update($articleId, ['cover_media_id' => (int) $asset['id']], $actorId, $expectedToken, $expectedToken !== null);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) {
                    unlink($storedPath);
                }
                throw new \RuntimeException('Failed to commit journal cover upload.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) {
                unlink($storedPath);
            }
            throw $e;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function addImage(int $articleId, UploadedFile $file, int $actorId, string $captionEn = '', string $captionTh = ''): array
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal image upload tx.');
        }
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $article = $this->db->table('journal_articles')->where('id', $articleId)->get()->getRowArray();
            if (! $article) {
                throw new \RuntimeException('Journal article not found.');
            }
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];

            $maxRow = $this->db->table('journal_images')->selectMax('display_order', 'm')->where('article_id', $articleId)->get()->getRowArray();
            $order = ((int) ($maxRow['m'] ?? 0)) + 1;
            $code = 'JIMG-' . strtoupper(bin2hex(random_bytes(4)));
            $now = AuditService::utcNow();
            $row = [
                'article_id'    => $articleId,
                'media_id'      => (int) $asset['id'],
                'image_code'    => $code,
                'caption_en'    => trim($captionEn) !== '' ? trim($captionEn) : null,
                'caption_th'    => trim($captionTh) !== '' ? trim($captionTh) : null,
                'display_order' => $order,
                'is_published'  => 1,
                'created_by'    => $actorId,
                'created_at'    => $now,
                'updated_by'    => null,
                'updated_at'    => null,
            ];
            if ($this->db->table('journal_images')->insert($row) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to link journal image ({$err['code']}): {$err['message']}");
            }
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'journal',
                'entity_type' => 'journal_images', 'entity_id' => $code, 'action' => 'create', 'new_values' => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) {
                    unlink($storedPath);
                }
                throw new \RuntimeException('Failed to commit journal image upload.');
            }
            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) {
                unlink($storedPath);
            }
            throw $e;
        }
    }

    /**
     * @param array<string, mixed> $input
     */
    public function updateImage(int $articleId, int $imageId, array $input, int $actorId): void
    {
        $row = $this->db->table('journal_images')->where('id', $imageId)->where('article_id', $articleId)->get()->getRowArray();
        if (! $row) {
            throw new \RuntimeException('Journal image not found.');
        }
        $upd = [
            'caption_en'   => $this->strOrNull($input, 'caption_en'),
            'caption_th'   => $this->strOrNull($input, 'caption_th'),
            'is_published' => $this->boolInt($input['is_published'] ?? 0),
            'updated_by'   => $actorId,
            'updated_at'   => AuditService::utcNow(),
        ];
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal image update tx.');
        }
        try {
            $this->db->table('journal_images')->where('id', $imageId)->update($upd);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'journal',
                'entity_type' => 'journal_images', 'entity_id' => (string) $row['image_code'],
                'action' => 'update', 'old_values' => $row, 'new_values' => $upd,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit journal image update.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function replaceImage(int $articleId, int $imageId, UploadedFile $file, int $actorId): void
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal image replace tx.');
        }
        $mediaSvc = new MediaStorageService($this->db);
        $storedPath = null;
        try {
            $row = $this->db->table('journal_images')->where('id', $imageId)->where('article_id', $articleId)->get()->getRowArray();
            if (! $row) {
                throw new \RuntimeException('Journal image not found.');
            }
            $asset = $mediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];
            $upd = [
                'media_id'   => (int) $asset['id'],
                'updated_by' => $actorId,
                'updated_at' => AuditService::utcNow(),
            ];
            $this->db->table('journal_images')->where('id', $imageId)->update($upd);
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'journal',
                'entity_type' => 'journal_images', 'entity_id' => (string) $row['image_code'],
                'action' => 'update', 'old_values' => ['media_id' => $row['media_id']], 'new_values' => ['media_id' => $asset['id']],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath)) {
                    unlink($storedPath);
                }
                throw new \RuntimeException('Failed to commit journal image replace.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath)) {
                unlink($storedPath);
            }
            throw $e;
        }
    }

    public function deleteImage(int $articleId, int $imageId, int $actorId): void
    {
        $row = $this->db->table('journal_images')->where('id', $imageId)->where('article_id', $articleId)->get()->getRowArray();
        if (! $row) {
            throw new \RuntimeException('Journal image not found.');
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal image delete tx.');
        }
        try {
            $this->db->table('journal_images')->where('id', $imageId)->where('article_id', $articleId)->delete();
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'journal',
                'entity_type' => 'journal_images', 'entity_id' => (string) $row['image_code'],
                'action' => 'delete', 'old_values' => $row,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit journal image delete.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function reorderImages(int $articleId, int $imageId, string $direction, int $actorId): void
    {
        $rows = $this->db->table('journal_images')
            ->where('article_id', $articleId)
            ->orderBy('display_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
        $idx = null;
        foreach ($rows as $i => $r) {
            if ((int) $r['id'] === $imageId) {
                $idx = $i;
                break;
            }
        }
        if ($idx === null) {
            throw new \RuntimeException('Journal image not found.');
        }
        $swapIdx = $direction === 'up' ? $idx - 1 : $idx + 1;
        if ($swapIdx < 0 || $swapIdx >= count($rows)) {
            return;
        }
        $tmp = $rows[$idx];
        $rows[$idx] = $rows[$swapIdx];
        $rows[$swapIdx] = $tmp;

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start journal reorder tx.');
        }
        try {
            $now = AuditService::utcNow();
            foreach ($rows as $pos => $r) {
                $this->db->table('journal_images')->where('id', (int) $r['id'])->update([
                    'display_order' => $pos + 1,
                    'updated_by'    => $actorId,
                    'updated_at'    => $now,
                ]);
            }
            $this->audit->record($this->db, [
                'actor_id' => $actorId, 'actor_type' => 'admin_user', 'module' => 'journal',
                'entity_type' => 'journal_articles', 'entity_id' => (string) $articleId,
                'action' => 'reorder_images', 'new_values' => ['image_id' => $imageId, 'direction' => $direction],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit journal image reorder.');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Parse YouTube/Shorts/Vimeo/TikTok URLs safely.
     *
     * @return array{provider: string, source_url: string, embed_url: ?string}
     */
    public static function parseVideoUrl(string $rawUrl): array
    {
        $url = trim($rawUrl);
        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new \InvalidArgumentException('Valid YouTube, Vimeo, or TikTok video URL is required.');
        }
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new \InvalidArgumentException('Only http/https video URLs are permitted.');
        }
        if (str_contains($host, 'tiktok.com')) {
            $path = (string) ($parts['path'] ?? '');
            if (preg_match('#/video/(\d{10,25})#', $path, $m)) {
                return [
                    'provider'   => 'tiktok',
                    'source_url' => $url,
                    'embed_url'  => 'https://www.tiktok.com/embed/v2/' . $m[1],
                ];
            }
            return [
                'provider'   => 'tiktok',
                'source_url' => $url,
                'embed_url'  => null,
            ];
        }
        $parsed = ArtistService::parseVideoUrl($url);
        return [
            'provider'   => $parsed['provider'],
            'source_url' => $parsed['source_url'],
            'embed_url'  => $parsed['embed_url'],
        ];
    }

    private function normalizePublishedAt(mixed $raw, ?string $existing): ?string
    {
        $str = trim((string) ($raw ?? ''));
        if ($str === '') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $str)) {
            if ($existing !== null && str_starts_with($existing, $str)) {
                return $existing;
            }
            return $str . ' 00:00:00.000000';
        }
        return $str;
    }
}

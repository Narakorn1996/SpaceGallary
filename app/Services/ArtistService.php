<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Artists Domain Service (SG-CI4-P06A.1).
 * Manages Artists CRUD, child records, optimistic concurrency, media attachment,
 * publish/archive transitions, and central AuditService logging.
 */
class ArtistService
{
    private ConnectionInterface $db;
    private AuditService $audit;

    private const MUTABLE_FIELDS = [
        'slug', 'name_en', 'name_th', 'alias', 'specialty', 'nationality',
        'based_in', 'artistic_style', 'short_bio_en', 'short_bio_th',
        'bio_en', 'bio_th', 'statement_en', 'statement_th',
        'portrait_media_id', 'portrait_alt_en', 'portrait_alt_th', 'portrait_credit',
        'show_in_shop', 'is_featured', 'is_demo_sample', 'display_order',
    ];

    private const STRING_FIELDS = [
        'name_th', 'alias', 'specialty', 'nationality', 'based_in', 'artistic_style',
        'short_bio_en', 'short_bio_th', 'bio_en', 'bio_th', 'statement_en', 'statement_th',
        'portrait_alt_en', 'portrait_alt_th', 'portrait_credit',
    ];

    private const BOOL_FIELDS = ['show_in_shop', 'is_featured', 'is_demo_sample'];

    /**
     * Child table configuration for parameterized CRUD & ordering.
     *
     * @var array<string, array{fields: list<string>, ordered: bool, code_prefix: string}>
     */
    private const CHILD_TABLES = [
        'artist_education' => [
            'fields'      => ['year_period', 'degree', 'institution', 'country', 'description', 'display_order'],
            'ordered'     => true,
            'code_prefix' => 'edu',
        ],
        'artist_exhibitions' => [
            'fields'      => ['year_label', 'title', 'exhibition_type', 'venue', 'city_country', 'description', 'external_url', 'display_order'],
            'ordered'     => true,
            'code_prefix' => 'exh',
        ],
        'artist_gallery_images' => [
            'fields'      => ['media_id', 'caption_en', 'caption_th', 'alt_text', 'credit', 'display_order', 'is_published'],
            'ordered'     => true,
            'code_prefix' => 'gal',
        ],
        'artist_videos' => [
            'fields'      => ['provider', 'external_video_id', 'source_url', 'embed_url', 'title_en', 'title_th', 'description_en', 'description_th', 'display_order', 'is_published'],
            'ordered'     => true,
            'code_prefix' => 'vid',
        ],
        'artist_social_links' => [
            'fields'      => ['platform', 'url'],
            'ordered'     => false,
            'code_prefix' => '',
        ],
        'artist_awards' => [
            'fields'      => ['year_label', 'name', 'organization', 'description', 'display_order'],
            'ordered'     => true,
            'code_prefix' => 'aw',
        ],
    ];

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->audit = new AuditService();
    }

    /**
     * Deterministic concurrency token — always non-empty even when updated_at IS NULL.
     *
     * @param array<string, mixed> $artist
     */
    public static function versionToken(array $artist): string
    {
        $id      = (string) ($artist['id'] ?? '');
        $created = (string) ($artist['created_at'] ?? '');
        $updated = (string) ($artist['updated_at'] ?? 'NULL');
        if ($updated === '') {
            $updated = 'NULL';
        }

        return hash('sha256', $id . '|' . $created . '|' . $updated);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listAll(string $search = '', string $status = 'all'): array
    {
        $b = $this->db->table('artists a')
            ->select('a.*, m.media_uid AS portrait_media_uid')
            ->join('media_assets m', 'm.id = a.portrait_media_id', 'left');

        if ($search !== '') {
            $b->groupStart()
                ->like('a.name_en', $search)
                ->orLike('a.name_th', $search)
                ->orLike('a.artist_code', $search)
                ->orLike('a.slug', $search)
            ->groupEnd();
        }
        if ($status === 'published') {
            $b->where(['a.is_published' => 1, 'a.is_archived' => 0]);
        } elseif ($status === 'draft') {
            $b->where(['a.is_published' => 0, 'a.is_archived' => 0]);
        } elseif ($status === 'archived') {
            $b->where('a.is_archived', 1);
        }

        return $b->orderBy('a.display_order', 'ASC')->orderBy('a.id', 'ASC')->get()->getResultArray();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublishedDirectory(): array
    {
        return $this->db->table('artists a')
            ->select('a.*, m.media_uid AS portrait_media_uid')
            ->join('media_assets m', 'm.id = a.portrait_media_id', 'left')
            ->where(['a.is_published' => 1, 'a.is_archived' => 0])
            ->orderBy('a.display_order', 'ASC')
            ->orderBy('a.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getBySlugOrCode(string $slugOrCode, bool $publishedOnly = false): ?array
    {
        $target = trim($slugOrCode);
        if ($target === '') {
            return null;
        }
        $b = $this->db->table('artists a')
            ->select('a.*, m.media_uid AS portrait_media_uid')
            ->join('media_assets m', 'm.id = a.portrait_media_id', 'left')
            ->groupStart()
                ->where('a.slug', $target)
                ->orWhere('a.artist_code', $target)
            ->groupEnd();

        if ($publishedOnly) {
            $b->where(['a.is_published' => 1, 'a.is_archived' => 0]);
        }
        $artist = $b->get()->getRowArray();
        if (! $artist) {
            return null;
        }

        $artist['version_token'] = self::versionToken($artist);

        return $this->hydrateChildren($artist, $publishedOnly);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $artist = $this->db->table('artists a')
            ->select('a.*, m.media_uid AS portrait_media_uid')
            ->join('media_assets m', 'm.id = a.portrait_media_id', 'left')
            ->where('a.id', $id)
            ->get()
            ->getRowArray();

        if (! $artist) {
            return null;
        }

        $artist['version_token'] = self::versionToken($artist);

        return $this->hydrateChildren($artist, false);
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function createArtist(array $input, int $actorId): array
    {
        $data = $this->normalizeCreateInput($input);
        if ($data['name_en'] === '') {
            throw new \InvalidArgumentException('Artist English name (name_en) is required.');
        }
        $data['slug'] = $this->normalizeSlug($data['slug'] ?: $data['name_en']);
        if ($data['slug'] === '') {
            throw new \InvalidArgumentException('Valid URL slug is required.');
        }
        $code = trim((string) ($input['artist_code'] ?? ''));
        if ($code === '') {
            $code = 'art-' . substr($data['slug'], 0, 48) . '-' . substr(bin2hex(random_bytes(3)), 0, 6);
        }

        $now = AuditService::utcNow();
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start createArtist transaction.');
        }
        try {
            $insertRow = $data + [
                'artist_code'  => $code,
                'is_published' => 0,
                'is_archived'  => 0,
                'created_by'   => $actorId,
                'created_at'   => $now,
                'updated_by'   => null,
                'updated_at'   => null,
            ];
            if ($this->db->table('artists')->insert($insertRow) === false) {
                throw new \RuntimeException('Failed to insert artist.');
            }
            $id = (int) $this->db->insertID();

            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'artists',
                'entity_type' => 'artists',
                'entity_id'   => $code,
                'action'      => 'create',
                'new_values'  => $insertRow,
            ]);

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit createArtist.');
            }

            return $this->getById($id);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Partial-safe Artist update with mandatory optimistic concurrency verification.
     * Omitted fields preserve their existing persisted DB values; explicit clearing requires
     * passing the key explicitly (or clear_portrait_media_id=1 for portrait).
     *
     * @param array<string, mixed> $input
     * @return array{artist: array<string, mixed>, changed: bool}
     */
    public function updateArtist(
        int $id,
        array $input,
        int $actorId,
        ?string $expectedVersionToken = null,
        bool $requireVersionToken = true
    ): array {
        $ownsTx = ($this->db->transDepth === 0);
        if ($ownsTx && ! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start updateArtist transaction.');
        }

        try {
            $current = $this->db->query('SELECT * FROM artists WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) {
                throw new \RuntimeException('Artist not found.');
            }

            $actualToken = self::versionToken($current);
            $providedToken = trim((string) ($expectedVersionToken ?? ''));
            if ($requireVersionToken && $providedToken === '') {
                throw new \RuntimeException('CONFLICT: Missing concurrency version token. Reload before saving.');
            }
            if ($providedToken !== '') {
                $matchesToken = hash_equals($actualToken, $providedToken);
                $matchesLegacyUpdatedAt = (! empty($current['updated_at']) && hash_equals((string) $current['updated_at'], $providedToken));
                if (! $matchesToken && ! $matchesLegacyUpdatedAt) {
                    throw new \RuntimeException('CONFLICT: Artist was modified by another session. Reload before saving.');
                }
            }

            $data = $this->normalizeUpdateInput($input, $current);
            if ($data['name_en'] === '') {
                throw new \InvalidArgumentException('Artist English name (name_en) is required.');
            }
            if ($data['slug'] === '') {
                throw new \InvalidArgumentException('Valid URL slug is required.');
            }

            $diff = $this->audit->diffFields($current, $data, self::MUTABLE_FIELDS);
            if ($diff['new'] === []) {
                if ($ownsTx) {
                    $this->db->transCommit();
                }
                return ['artist' => $this->getById($id), 'changed' => false];
            }

            $now = AuditService::utcNow();
            $updatePayload = $diff['new'] + ['updated_by' => $actorId, 'updated_at' => $now];
            if ($this->db->table('artists')->where('id', $id)->update($updatePayload) === false) {
                $err = $this->db->error();
                throw new \RuntimeException('Failed to update artist (' . ($err['code'] ?? 0) . '): ' . ($err['message'] ?? 'unknown error'));
            }

            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'artists',
                'entity_type' => 'artists',
                'entity_id'   => (string) $current['artist_code'],
                'action'      => 'update',
                'old_values'  => $diff['old'],
                'new_values'  => $diff['new'],
            ]);

            if ($ownsTx) {
                if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                    $this->db->transRollback();
                    throw new \RuntimeException('Failed to commit updateArtist.');
                }
            }

            return ['artist' => $this->getById($id), 'changed' => true];
        } catch (\Throwable $e) {
            if ($ownsTx) {
                $this->db->transRollback();
            }
            throw $e;
        }
    }

    /**
     * Atomically upload a media file and attach it as portrait or gallery image.
     * Rolls back DB and deletes physical file on any failure (no orphan records or files).
     *
     * @param array<string, mixed> $meta
     * @return array<string, mixed>
     */
    public function attachUploadedMedia(
        int $artistId,
        UploadedFile $file,
        string $role,
        array $meta,
        int $actorId,
        MediaStorageService $mediaSvc,
        ?string $expectedVersionToken = null
    ): array {
        if (! in_array($role, ['portrait', 'gallery'], true)) {
            throw new \InvalidArgumentException('Unsupported media attachment role.');
        }

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start media attachment transaction.');
        }

        // Enforce coordinated single DB connection for transaction atomicity (P06-R05)
        $coordinatedMediaSvc = new MediaStorageService($this->db);

        $storedPath = null;
        try {
            $asset = $coordinatedMediaSvc->storeUploadedFile($file, $actorId, 'private');
            $storedPath = WRITEPATH . 'uploads/' . $asset['storage_key'];

            if ($role === 'portrait') {
                $this->updateArtist(
                    $artistId,
                    ['portrait_media_id' => (int) $asset['id']],
                    $actorId,
                    $expectedVersionToken,
                    $expectedVersionToken !== null
                );
            } else {
                $this->saveChildRecord('artist_gallery_images', $artistId, [
                    'media_id'      => (int) $asset['id'],
                    'caption_en'    => $meta['caption_en'] ?? null,
                    'caption_th'    => $meta['caption_th'] ?? null,
                    'alt_text'      => $meta['alt_text'] ?? null,
                    'credit'        => $meta['credit'] ?? null,
                    'display_order' => (int) ($meta['display_order'] ?? 1),
                    'is_published'  => isset($meta['is_published']) ? (int) (bool) $meta['is_published'] : 1,
                ], $actorId);
            }

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                if ($storedPath && is_file($storedPath) && ! unlink($storedPath)) {
                    log_message('error', 'ArtistService::attachUploadedMedia cleanup failed: ' . $storedPath);
                }
                throw new \RuntimeException('Failed to commit media attachment.');
            }

            return $asset;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            if ($storedPath && is_file($storedPath) && ! unlink($storedPath)) {
                log_message('error', 'ArtistService::attachUploadedMedia cleanup failed: ' . $storedPath);
            }
            throw $e;
        }
    }

    /**
     * Save (create or update) a child record for an artist with full audit tracking.
     *
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function saveChildRecord(string $table, int $artistId, array $input, int $actorId, ?int $rowId = null): array
    {
        if (! isset(self::CHILD_TABLES[$table])) {
            throw new \InvalidArgumentException('Unsupported artist child table: ' . $table);
        }
        $cfg = self::CHILD_TABLES[$table];
        $ownsTx = ($this->db->transDepth === 0);
        if ($ownsTx && ! $this->db->transBegin()) {
            throw new \RuntimeException("Failed to start {$table} save transaction.");
        }

        try {
            $artist = $this->db->query('SELECT id, artist_code FROM artists WHERE id = ? FOR UPDATE', [$artistId])->getRowArray();
            if (! $artist) {
                throw new \RuntimeException('Artist not found.');
            }

            $now = AuditService::utcNow();
            $payload = [];
            foreach ($cfg['fields'] as $f) {
                if (! array_key_exists($f, $input) && $rowId !== null) {
                    continue;
                }
                if ($f === 'display_order') {
                    $payload[$f] = max(1, (int) ($input[$f] ?? 1));
                } elseif ($f === 'is_published') {
                    $payload[$f] = array_key_exists($f, $input)
                        ? (($input[$f] === true || $input[$f] === 1 || $input[$f] === '1' || $input[$f] === 'on') ? 1 : 0)
                        : ($table === 'artist_videos' || $table === 'artist_gallery_images' ? 1 : 0);
                } elseif ($f === 'media_id') {
                    $payload[$f] = (int) ($input[$f] ?? 0);
                } else {
                    $v = trim((string) ($input[$f] ?? ''));
                    $payload[$f] = $v === '' ? null : $v;
                }
            }

            // P06-R03 / P06-R04 domain validation per child table
            if ($table === 'artist_videos') {
                if ($rowId === null || array_key_exists('source_url', $input)) {
                    $parsed = self::parseVideoUrl((string) ($payload['source_url'] ?? ''));
                    $payload['provider']          = $parsed['provider'];
                    $payload['external_video_id'] = $parsed['external_video_id'];
                    $payload['source_url']        = $parsed['source_url'];
                    $payload['embed_url']         = $parsed['embed_url'];
                }
            } elseif ($table === 'artist_social_links') {
                if ($rowId === null || array_key_exists('platform', $input)) {
                    $platform = strtolower(trim((string) ($payload['platform'] ?? '')));
                    if (! in_array($platform, ['website', 'instagram', 'facebook'], true)) {
                        throw new \InvalidArgumentException('Unsupported social platform. Allowed: website, instagram, facebook.');
                    }
                    $payload['platform'] = $platform;
                }
                if ($rowId === null || array_key_exists('url', $input)) {
                    $url = trim((string) ($payload['url'] ?? ''));
                    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
                    if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false || ! in_array($scheme, ['http', 'https'], true)) {
                        throw new \InvalidArgumentException('Valid http/https URL is required for social link.');
                    }
                    $payload['url'] = $url;
                }
            } elseif ($table === 'artist_education') {
                if ($rowId === null && (empty($payload['degree']) || empty($payload['institution']))) {
                    throw new \InvalidArgumentException('Education degree and institution are required.');
                }
            } elseif ($table === 'artist_exhibitions') {
                if ($rowId === null && empty($payload['title'])) {
                    throw new \InvalidArgumentException('Exhibition title is required.');
                }
            }

            if ($rowId !== null && $rowId > 0) {
                $existing = $this->db->table($table)->where(['id' => $rowId, 'artist_id' => $artistId])->get()->getRowArray();
                if (! $existing) {
                    throw new \RuntimeException('Child record not found for this artist.');
                }
                $diff = $this->audit->diffFields($existing, $payload, $cfg['fields']);
                if ($diff['new'] !== []) {
                    if ($this->db->table($table)->where(['id' => $rowId, 'artist_id' => $artistId])->update($diff['new'] + [
                        'updated_by' => $actorId,
                        'updated_at' => $now,
                    ]) === false) {
                        $err = $this->db->error();
                        throw new \RuntimeException("Failed to update {$table} ({$err['code']}): {$err['message']}");
                    }
                    $this->audit->record($this->db, [
                        'actor_id'    => $actorId,
                        'actor_type'  => 'admin_user',
                        'module'      => 'artists',
                        'entity_type' => $table,
                        'entity_id'   => (string) $rowId,
                        'action'      => 'update',
                        'old_values'  => $diff['old'],
                        'new_values'  => $diff['new'],
                    ]);
                }
                $savedId = $rowId;
            } else {
                $insertRow = $payload + [
                    'artist_id'  => $artistId,
                    'created_by' => $actorId,
                    'created_at' => $now,
                    'updated_by' => null,
                    'updated_at' => null,
                ];
                if ($cfg['code_prefix'] !== '') {
                    $codeCol = match ($table) {
                        'artist_gallery_images' => 'gallery_item_code',
                        'artist_videos'         => 'video_code',
                        default                 => 'entry_code',
                    };
                    $insertRow[$codeCol] = $cfg['code_prefix'] . '-' . bin2hex(random_bytes(5));
                }
                if ($this->db->table($table)->insert($insertRow) === false) {
                    throw new \RuntimeException("Failed to insert {$table} row.");
                }
                $savedId = (int) $this->db->insertID();
                $this->audit->record($this->db, [
                    'actor_id'    => $actorId,
                    'actor_type'  => 'admin_user',
                    'module'      => 'artists',
                    'entity_type' => $table,
                    'entity_id'   => (string) $savedId,
                    'action'      => 'create',
                    'new_values'  => $insertRow,
                ]);
            }

            if ($ownsTx) {
                if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                    $this->db->transRollback();
                    throw new \RuntimeException("Failed to commit {$table} save.");
                }
            }

            return $this->db->table($table)->where('id', $savedId)->get()->getRowArray();
        } catch (\Throwable $e) {
            if ($ownsTx) {
                $this->db->transRollback();
            }
            throw $e;
        }
    }

    public function deleteChildRecord(string $table, int $artistId, int $rowId, int $actorId): void
    {
        if (! isset(self::CHILD_TABLES[$table])) {
            throw new \InvalidArgumentException('Unsupported artist child table: ' . $table);
        }
        if (! $this->db->transBegin()) {
            throw new \RuntimeException("Failed to start {$table} delete transaction.");
        }
        try {
            $existing = $this->db->table($table)->where(['id' => $rowId, 'artist_id' => $artistId])->get()->getRowArray();
            if (! $existing) {
                throw new \RuntimeException('Child record not found.');
            }
            if ($this->db->table($table)->where(['id' => $rowId, 'artist_id' => $artistId])->delete() === false) {
                throw new \RuntimeException("Failed to delete {$table} row.");
            }
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'artists',
                'entity_type' => $table,
                'entity_id'   => (string) $rowId,
                'action'      => 'delete',
                'old_values'  => $existing,
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException("Failed to commit {$table} delete.");
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * @param list<int> $orderedIds
     */
    public function reorderChildRecords(string $table, int $artistId, array $orderedIds, int $actorId): void
    {
        if (! isset(self::CHILD_TABLES[$table]) || ! self::CHILD_TABLES[$table]['ordered']) {
            throw new \InvalidArgumentException('Table does not support ordering: ' . $table);
        }
        $normalized = [];
        foreach ($orderedIds as $rawId) {
            $idInt = (int) $rawId;
            if ($idInt <= 0) {
                throw new \InvalidArgumentException('Invalid child record ID in reorder list.');
            }
            if (in_array($idInt, $normalized, true)) {
                throw new \InvalidArgumentException('Duplicate child record ID in reorder list.');
            }
            $normalized[] = $idInt;
        }
        if ($normalized === []) {
            throw new \InvalidArgumentException('Reorder ID list cannot be empty.');
        }

        if (! $this->db->transBegin()) {
            throw new \RuntimeException("Failed to start {$table} reorder transaction.");
        }
        try {
            $existingRows = $this->db->table($table)
                ->select('id, display_order')
                ->where('artist_id', $artistId)
                ->whereIn('id', $normalized)
                ->get()
                ->getResultArray();
            if (count($existingRows) !== count($normalized)) {
                throw new \InvalidArgumentException('Reorder list contains IDs not owned by this artist.');
            }
            $currentOrders = [];
            foreach ($existingRows as $r) {
                $currentOrders[(int) $r['id']] = (int) $r['display_order'];
            }

            $now = AuditService::utcNow();
            $changedIds = [];
            $pos = 1;
            foreach ($normalized as $rowId) {
                if (($currentOrders[$rowId] ?? 0) !== $pos) {
                    if ($this->db->table($table)
                        ->where(['id' => $rowId, 'artist_id' => $artistId])
                        ->update(['display_order' => $pos, 'updated_by' => $actorId, 'updated_at' => $now]) === false) {
                        $err = $this->db->error();
                        throw new \RuntimeException("Failed to reorder {$table} ({$err['code']}): {$err['message']}");
                    }
                    $changedIds[] = $rowId;
                }
                $pos++;
            }

            if ($changedIds !== []) {
                $this->audit->record($this->db, [
                    'actor_id'    => $actorId,
                    'actor_type'  => 'admin_user',
                    'module'      => 'artists',
                    'entity_type' => $table,
                    'entity_id'   => (string) $artistId,
                    'action'      => 'reorder',
                    'new_values'  => ['ordered_ids' => $normalized],
                ]);
            }
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException("Failed to commit {$table} reorder.");
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Canonical server-side YouTube & Vimeo URL parser (P06-R03).
     *
     * @return array{provider: string, external_video_id: string, source_url: string, embed_url: string}
     */
    public static function parseVideoUrl(string $rawUrl): array
    {
        $url = trim($rawUrl);
        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new \InvalidArgumentException('Valid YouTube or Vimeo video URL is required.');
        }
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        $path = (string) ($parts['path'] ?? '');
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new \InvalidArgumentException('Only http/https video URLs are permitted.');
        }

        // YouTube watch / shorts / embed / youtu.be
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true)) {
            $videoId = '';
            if ($host === 'youtu.be') {
                $videoId = trim($path, '/');
            } elseif (preg_match('#^/(?:shorts|embed)/([A-Za-z0-9_-]{11})#', $path, $m)) {
                $videoId = $m[1];
            } else {
                parse_str((string) ($parts['query'] ?? ''), $q);
                $videoId = (string) ($q['v'] ?? '');
            }
            if (! preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
                throw new \InvalidArgumentException('Invalid YouTube video ID.');
            }
            return [
                'provider'          => 'youtube',
                'external_video_id' => $videoId,
                'source_url'        => 'https://www.youtube.com/watch?v=' . $videoId,
                'embed_url'         => 'https://www.youtube-nocookie.com/embed/' . $videoId,
            ];
        }

        // Vimeo
        if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)) {
            if (! preg_match('#^/(?:video/)?(\d{4,15})#', $path, $m)) {
                throw new \InvalidArgumentException('Invalid Vimeo video ID.');
            }
            $videoId = $m[1];
            return [
                'provider'          => 'vimeo',
                'external_video_id' => $videoId,
                'source_url'        => 'https://vimeo.com/' . $videoId,
                'embed_url'         => 'https://player.vimeo.com/video/' . $videoId,
            ];
        }

        throw new \InvalidArgumentException('Unsupported video provider. Only YouTube and Vimeo URLs are supported.');
    }

    /**
     * @return array<string, mixed>
     */
    public function setPublished(int $id, bool $publish, int $actorId): array
    {
        return $this->toggleFlag($id, 'is_published', $publish ? 1 : 0, $publish ? 'publish' : 'unpublish', $actorId);
    }

    /**
     * @return array<string, mixed>
     */
    public function setArchived(int $id, bool $archive, int $actorId): array
    {
        return $this->toggleFlag($id, 'is_archived', $archive ? 1 : 0, $archive ? 'archive' : 'restore', $actorId);
    }

    /**
     * @return array<string, mixed>
     */
    private function toggleFlag(int $id, string $col, int $val, string $action, int $actorId): array
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException("Failed to start {$action} transaction.");
        }
        try {
            $current = $this->db->query('SELECT * FROM artists WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $current) {
                throw new \RuntimeException('Artist not found.');
            }
            if ((int) $current[$col] === $val) {
                $this->db->transCommit();
                return $this->getById($id);
            }

            $now = AuditService::utcNow();
            $this->db->table('artists')->where('id', $id)->update([
                $col         => $val,
                'updated_by' => $actorId,
                'updated_at' => $now,
            ]);
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'artists',
                'entity_type' => 'artists',
                'entity_id'   => (string) $current['artist_code'],
                'action'      => $action,
                'old_values'  => [$col => (int) $current[$col]],
                'new_values'  => [$col => $val],
            ]);

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException("Failed to commit {$action}.");
            }

            return $this->getById($id);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * @param array<string, mixed> $artist
     * @return array<string, mixed>
     */
    private function hydrateChildren(array $artist, bool $publishedOnly): array
    {
        $id = (int) $artist['id'];
        $artist['education'] = $this->db->table('artist_education')
            ->where('artist_id', $id)->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
        $artist['exhibitions'] = $this->db->table('artist_exhibitions')
            ->where('artist_id', $id)->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();

        $gal = $this->db->table('artist_gallery_images g')
            ->select('g.*, m.media_uid, m.mime_type, m.original_filename')
            ->join('media_assets m', 'm.id = g.media_id')
            ->where('g.artist_id', $id);
        if ($publishedOnly) {
            $gal->where('g.is_published', 1);
        }
        $artist['gallery'] = $gal->orderBy('g.display_order', 'ASC')->orderBy('g.id', 'ASC')->get()->getResultArray();

        $vid = $this->db->table('artist_videos')->where('artist_id', $id);
        if ($publishedOnly) {
            $vid->where('is_published', 1);
        }
        $artist['videos'] = $vid->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
        $artist['social_links'] = $this->db->table('artist_social_links')->where('artist_id', $id)->orderBy('id', 'ASC')->get()->getResultArray();

        // Awards (check privilege metadata first so missing grant never poisons an open transaction!)
        $awardsAllowed = false;
        try {
            $dbName = $this->db->getDatabase();
            $privRow = $this->db->query(
                "SELECT COUNT(*) AS c FROM information_schema.TABLE_PRIVILEGES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'artist_awards' AND PRIVILEGE_TYPE = 'SELECT'",
                [$dbName]
            )->getRowArray();
            $awardsAllowed = ((int) ($privRow['c'] ?? 0)) > 0;
        } catch (\Throwable $e) {
            $awardsAllowed = false;
        }
        if ($awardsAllowed) {
            $artist['awards'] = $this->db->table('artist_awards')->where('artist_id', $id)->orderBy('display_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
            $artist['awards_grant_ready'] = true;
        } else {
            $artist['awards'] = [];
            $artist['awards_grant_ready'] = false;
        }

        // Derived Current Exhibitions (read-only from Exhibition Management)
        try {
            $artist['current_exhibitions'] = $this->db->table('exhibitions e')
                ->distinct()
                ->select('e.id, e.exhibition_code, e.title_en, e.venue, e.date_range_label, e.is_published, e.currently_exhibiting')
                ->join('exhibition_artworks ea', 'ea.exhibition_id = e.id', 'left')
                ->join('artworks aw', 'aw.id = ea.artwork_id', 'left')
                ->where('e.is_published', 1)
                ->where('e.currently_exhibiting', 1)
                ->groupStart()
                    ->where('e.lead_artist_id', $id)
                    ->orWhere('aw.artist_id', $id)
                ->groupEnd()
                ->orderBy('e.display_order', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            $artist['current_exhibitions'] = [];
        }

        // Linked Artworks (published-only on frontend, all on backend)
        $awBuilder = $this->db->table('artworks aw')
            ->select('aw.id, aw.artwork_code, aw.title_en, aw.medium_tech, aw.dimensions, aw.year_label, aw.price_usd, aw.is_price_tbc, aw.status, aw.is_published, aw.show_in_shop, aw.display_order, m.media_uid AS main_media_uid')
            ->join('media_assets m', 'm.id = aw.main_media_id', 'left')
            ->where('aw.artist_id', $id);
        if ($publishedOnly) {
            $awBuilder->where('aw.is_published', 1);
        }
        $artist['artworks'] = $awBuilder
            ->orderBy('aw.display_order', 'ASC')
            ->orderBy('aw.id', 'DESC')
            ->get()
            ->getResultArray();

        return $artist;
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    private function normalizeCreateInput(array $input): array
    {
        $out = [
            'slug'              => (string) ($input['slug'] ?? ''),
            'name_en'           => trim((string) ($input['name_en'] ?? '')),
            'portrait_media_id' => ! empty($input['portrait_media_id']) ? (int) $input['portrait_media_id'] : null,
            'display_order'     => max(1, (int) ($input['display_order'] ?? 1)),
        ];

        foreach (self::STRING_FIELDS as $k) {
            $v = array_key_exists($k, $input) ? trim((string) $input[$k]) : '';
            $out[$k] = $v === '' ? null : $v;
        }
        foreach (self::BOOL_FIELDS as $k) {
            $out[$k] = ! empty($input[$k]) ? 1 : 0;
        }

        return $out;
    }

    /**
     * Preserves omitted fields from $current; only modifies keys explicitly supplied in $input.
     *
     * @param array<string, mixed> $input
     * @param array<string, mixed> $current
     * @return array<string, mixed>
     */
    private function normalizeUpdateInput(array $input, array $current): array
    {
        $out = [];
        foreach (self::MUTABLE_FIELDS as $k) {
            $out[$k] = $current[$k] ?? null;
        }

        if (array_key_exists('name_en', $input)) {
            $out['name_en'] = trim((string) $input['name_en']);
        }
        if (array_key_exists('slug', $input)) {
            $rawSlug = trim((string) $input['slug']);
            $out['slug'] = $this->normalizeSlug($rawSlug !== '' ? $rawSlug : (string) $out['name_en']);
        }
        if (array_key_exists('display_order', $input)) {
            $out['display_order'] = max(1, (int) $input['display_order']);
        }

        foreach (self::STRING_FIELDS as $k) {
            if (array_key_exists($k, $input)) {
                $v = trim((string) $input[$k]);
                $out[$k] = $v === '' ? null : $v;
            }
        }
        foreach (self::BOOL_FIELDS as $k) {
            if (array_key_exists($k, $input)) {
                $val = $input[$k];
                $out[$k] = ($val === true || $val === 1 || $val === '1' || $val === 'on' || $val === 'true') ? 1 : 0;
            }
        }

        if (! empty($input['clear_portrait_media_id'])) {
            $out['portrait_media_id'] = null;
        } elseif (array_key_exists('portrait_media_id', $input)) {
            $raw = $input['portrait_media_id'];
            if ($raw === null || $raw === '') {
                $out['portrait_media_id'] = null;
            } else {
                $out['portrait_media_id'] = (int) $raw;
            }
        }

        return $out;
    }

    private function normalizeSlug(string $raw): string
    {
        $s = strtolower(trim($raw));
        $s = preg_replace('/[^a-z0-9-]+/', '-', $s) ?? '';
        return trim($s, '-');
    }
}

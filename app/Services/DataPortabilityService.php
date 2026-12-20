<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;

/**
 * Server-Side Data Portability & SHA-256 Media Integrity Service (Batch C #9).
 * Replaces browser-only localStorage/IndexedDB export/import with authenticated,
 * transactional MariaDB operations, dry-run diffing, audit logging, and safe
 * migration_provenance recording (preserving least-privilege runtime isolation).
 */
class DataPortabilityService
{
    public const SCHEMA_NAME    = 'the-collected-space-ci4-snapshot';
    public const SCHEMA_VERSION = '2.0.0';
    public const APP_VERSION    = 'CI4-P0-Production';

    private const ALLOWED_SCHEMAS = [
        self::SCHEMA_NAME,
        'the-collected-space-uat-snapshot',
    ];

    private const FORBIDDEN_KEYS = ['__proto__', 'constructor', 'prototype'];

    private ConnectionInterface $db;
    private AuditService $audit;

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->audit = new AuditService();
    }

    /**
     * Build a portable JSON snapshot bundle from live MariaDB tables.
     *
     * @param list<string> $categories
     * @return array<string, mixed>
     */
    public function exportBundle(string $exportMode, array $categories, bool $settingsOnly, int $actorId): array
    {
        $mode = $exportMode === 'private_backup' ? 'private_backup' : 'client_uat';
        $isPrivate = ($mode === 'private_backup');
        $effectiveSettingsOnly = (! $isPrivate && $settingsOnly);

        $allowedCats = ['settings'];
        if (! $effectiveSettingsOnly) {
            $allowedCats = array_merge($allowedCats, ['catalog', 'journal', 'media']);
        }
        $selectedCats = [];
        foreach ($categories as $cat) {
            $c = trim((string) $cat);
            if (in_array($c, $allowedCats, true) && ! in_array($c, $selectedCats, true)) {
                $selectedCats[] = $c;
            }
        }
        if ($selectedCats === []) {
            $selectedCats = ['settings'];
        }

        $data = [];
        $counts = [];
        $mediaTotalBytes = 0;

        if (in_array('catalog', $selectedCats, true)) {
            $data['artists'] = $this->db->table('artists')->orderBy('id', 'ASC')->get()->getResultArray();
            $data['artworks'] = $this->db->table('artworks')->orderBy('id', 'ASC')->get()->getResultArray();
            $data['exhibitions'] = $this->db->table('exhibitions')->orderBy('id', 'ASC')->get()->getResultArray();
            $data['spaces'] = $this->db->table('spaces')->orderBy('id', 'ASC')->get()->getResultArray();
            $data['contentSections'] = $this->db->table('website_content_sections')->orderBy('id', 'ASC')->get()->getResultArray();

            $counts['artists'] = count($data['artists']);
            $counts['artworks'] = count($data['artworks']);
            $counts['exhibitions'] = count($data['exhibitions']);
            $counts['spaces'] = count($data['spaces']);
            $counts['contentSections'] = count($data['contentSections']);
        }

        if (in_array('journal', $selectedCats, true)) {
            $data['journalArticles'] = $this->db->table('journal_articles')->orderBy('id', 'ASC')->get()->getResultArray();
            $counts['journalArticles'] = count($data['journalArticles']);
        }

        if (in_array('settings', $selectedCats, true)) {
            $rawSettings = $this->db->table('website_settings')->orderBy('setting_key', 'ASC')->get()->getResultArray();
            $sanitizedSettings = [];
            foreach ($rawSettings as $row) {
                $json = json_decode((string) ($row['setting_json'] ?? '{}'), true);
                if (! is_array($json)) {
                    $json = [];
                }
                if (! $isPrivate && isset($json['payment']['bankTransfer']) && is_array($json['payment']['bankTransfer'])) {
                    // Safe Client UAT Export redacts bank account details
                    $json['payment']['bankTransfer'] = [
                        'bankName'      => '',
                        'accountHolder' => '',
                        'accountNumber' => '',
                        'branch'        => '',
                        'swiftCode'     => '',
                        'instructions'  => '',
                    ];
                }
                $sanitizedSettings[] = [
                    'setting_key'    => (string) $row['setting_key'],
                    'config_version' => (int) ($row['config_version'] ?? 1),
                    'setting_json'   => $json,
                ];
            }
            $data['settings'] = $sanitizedSettings;
            $counts['settings'] = count($sanitizedSettings);
        }

        if (in_array('media', $selectedCats, true)) {
            $mediaRows = $this->db->table('media_assets')
                ->select('media_uid, original_filename, mime_type, file_extension, byte_size, sha256_hash, width_px, height_px, visibility, created_at')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
            foreach ($mediaRows as $m) {
                $mediaTotalBytes += (int) ($m['byte_size'] ?? 0);
            }
            $data['mediaAssets'] = $mediaRows;
            $counts['mediaAssets'] = count($mediaRows);
        }

        $excluded = [
            'users', 'password_hashes', 'roles', 'permissions', 'audit_logs', 'sessions',
            'customers (P1 deferred)', 'orders (P1 deferred)', 'enquiries (P1 deferred)', 'payments (P1 deferred)',
        ];
        if (! $isPrivate) {
            $excluded[] = 'bank_transfer_details';
        }

        $bundle = [
            'schema'                => self::SCHEMA_NAME,
            'schemaVersion'         => self::SCHEMA_VERSION,
            'appVersion'            => self::APP_VERSION,
            'exportMode'            => $mode,
            'importScope'           => $effectiveSettingsOnly ? 'settings_only' : 'full_snapshot',
            'exportedAt'            => gmdate('Y-m-d\TH:i:s\Z'),
            'categories'            => $selectedCats,
            'recordCounts'          => $counts,
            'mediaSummary'          => [
                'count'      => (int) ($counts['mediaAssets'] ?? 0),
                'totalBytes' => $mediaTotalBytes,
            ],
            'sensitiveDataExcluded' => $excluded,
            'warnings'              => [
                'Media manifest exports metadata and SHA-256 checksums. Transfer binary files separately via secure backup or tools/ci4/import_owner_media.php.',
            ],
            'data'                  => $data,
        ];

        $this->audit->record($this->db, [
            'actor_id'    => $actorId,
            'actor_type'  => 'admin_user',
            'module'      => 'data_portability',
            'entity_type' => 'snapshot_bundle',
            'entity_id'   => 'EXP-' . strtoupper(bin2hex(random_bytes(4))),
            'action'      => 'export',
            'new_values'  => [
                'exportMode'   => $mode,
                'settingsOnly' => $effectiveSettingsOnly,
                'categories'   => $selectedCats,
                'counts'       => $counts,
            ],
        ]);

        return $bundle;
    }

    /**
     * Strict server-side JSON validation + live MariaDB dry-run diff preview.
     *
     * @return array<string, mixed>
     */
    public function validateBundle(string $rawJson): array
    {
        $errors = [];
        $warnings = [];
        $conflicts = [];

        if (trim($rawJson) === '') {
            return ['valid' => false, 'errors' => ['Snapshot JSON payload is empty.']];
        }

        $decoded = json_decode($rawJson, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            return ['valid' => false, 'errors' => ['Invalid JSON syntax: ' . json_last_error_msg()]];
        }

        $pollutionKey = $this->findForbiddenKey($decoded);
        if ($pollutionKey !== null) {
            return ['valid' => false, 'errors' => ["Security check failed: forbidden key '{$pollutionKey}' detected."]];
        }

        $schema = (string) ($decoded['schema'] ?? '');
        if (! in_array($schema, self::ALLOWED_SCHEMAS, true)) {
            $errors[] = 'Unsupported schema identifier: ' . ($schema !== '' ? $schema : '(missing)');
        }
        $data = $decoded['data'] ?? null;
        if (! is_array($data)) {
            $errors[] = 'Missing or invalid "data" object.';
        }

        $exportMode = ((string) ($decoded['exportMode'] ?? 'client_uat')) === 'private_backup' ? 'private_backup' : 'client_uat';
        $importScope = ((string) ($decoded['importScope'] ?? 'full_snapshot')) === 'settings_only' ? 'settings_only' : 'full_snapshot';

        $counts = [];
        $diff = [];
        $mediaCount = 0;
        $mediaBytes = 0;
        $mediaVerified = 0;

        if (is_array($data)) {
            // Check each supported entity collection
            $entitySpecs = [
                'artists'         => ['table' => 'artists', 'key' => 'slug'],
                'artworks'        => ['table' => 'artworks', 'key' => 'slug'],
                'exhibitions'     => ['table' => 'exhibitions', 'key' => 'slug'],
                'spaces'          => ['table' => 'spaces', 'key' => 'slug'],
                'contentSections' => ['table' => 'website_content_sections', 'key' => 'section_key'],
                'journalArticles' => ['table' => 'journal_articles', 'key' => 'slug'],
                'settings'        => ['table' => 'website_settings', 'key' => 'setting_key'],
            ];

            foreach ($entitySpecs as $jsonKey => $spec) {
                if (! array_key_exists($jsonKey, $data)) {
                    $counts[$jsonKey] = 0;
                    continue;
                }
                if (! is_array($data[$jsonKey])) {
                    $errors[] = "Field data.{$jsonKey} must be an array.";
                    continue;
                }
                $rows = $data[$jsonKey];
                $counts[$jsonKey] = count($rows);

                $existingKeys = [];
                $dbRows = $this->db->table($spec['table'])->select($spec['key'])->get()->getResultArray();
                foreach ($dbRows as $r) {
                    $existingKeys[(string) $r[$spec['key']]] = true;
                }

                $createCnt = 0;
                $updateCnt = 0;
                foreach ($rows as $row) {
                    if (! is_array($row)) {
                        $errors[] = "Invalid row inside data.{$jsonKey}; expected object.";
                        continue;
                    }
                    $kVal = trim((string) ($row[$spec['key']] ?? ''));
                    if ($kVal === '') {
                        $errors[] = "Missing required key '{$spec['key']}' in data.{$jsonKey}.";
                        continue;
                    }
                    if (isset($existingKeys[$kVal])) {
                        $updateCnt++;
                    } else {
                        $createCnt++;
                    }
                }
                $diff[$jsonKey] = ['total' => count($rows), 'create' => $createCnt, 'update' => $updateCnt];
                if ($updateCnt > 0) {
                    $conflicts[] = "{$jsonKey}: {$updateCnt} existing record(s) will be updated";
                }
            }

            // Media SHA-256 verification when dataUrl/base64 is embedded
            $mediaList = $data['mediaAssets'] ?? $data['media'] ?? [];
            if (is_array($mediaList)) {
                $mediaCount = count($mediaList);
                foreach ($mediaList as $idx => $m) {
                    if (! is_array($m)) {
                        continue;
                    }
                    $mediaBytes += (int) ($m['byte_size'] ?? $m['size'] ?? 0);
                    $expectedSha = strtolower(trim((string) ($m['sha256_hash'] ?? $m['sha256'] ?? '')));
                    $b64 = (string) ($m['dataUrl'] ?? $m['base64'] ?? '');
                    if ($b64 !== '' && str_contains($b64, 'base64,')) {
                        [, $encoded] = explode('base64,', $b64, 2);
                        $bin = base64_decode($encoded, true);
                        if ($bin === false) {
                            $errors[] = "Media item #{$idx}: invalid base64 payload.";
                            continue;
                        }
                        $actualSha = hash('sha256', $bin);
                        if ($expectedSha !== '' && ! hash_equals($expectedSha, $actualSha)) {
                            $errors[] = "Media item #{$idx}: SHA-256 checksum mismatch.";
                        } else {
                            $mediaVerified++;
                        }
                    } elseif ($expectedSha !== '' && preg_match('/^[a-f0-9]{64}$/', $expectedSha)) {
                        $mediaVerified++;
                    }
                }
            }
        }

        if ($errors !== []) {
            return ['valid' => false, 'errors' => $errors];
        }

        return [
            'valid'             => true,
            'errors'            => [],
            'warnings'          => $warnings,
            'existingConflicts' => $conflicts,
            'preview'           => [
                'schema'                => $schema,
                'schemaVersion'         => (string) ($decoded['schemaVersion'] ?? '1.0.0'),
                'appVersion'            => (string) ($decoded['appVersion'] ?? 'unknown'),
                'exportedAt'            => (string) ($decoded['exportedAt'] ?? 'unknown'),
                'exportMode'            => $exportMode,
                'importScope'           => $importScope,
                'categories'            => is_array($decoded['categories'] ?? null) ? array_values($decoded['categories']) : array_keys($diff),
                'recordCounts'          => $counts,
                'diff'                  => $diff,
                'mediaSummary'          => ['count' => $mediaCount, 'totalBytes' => $mediaBytes],
                'checksumVerifiedCount' => $mediaVerified,
                'provenanceTableReady'  => $this->canWriteProvenanceTable(),
            ],
        ];
    }

    /**
     * Transactional snapshot import with rollback on any error + audit/provenance logging.
     *
     * @return array<string, mixed>
     */
    public function importBundle(string $rawJson, int $actorId): array
    {
        $check = $this->validateBundle($rawJson);
        if (! $check['valid']) {
            throw new \InvalidArgumentException(implode(' ', $check['errors']));
        }

        $decoded = json_decode($rawJson, true);
        $data = (array) ($decoded['data'] ?? []);
        $batchUid = 'IMP-' . strtoupper(bin2hex(random_bytes(6)));
        $now = AuditService::utcNow();
        $canProvenance = $this->canWriteProvenanceTable();
        $settingsOnly = ((string) ($decoded['importScope'] ?? '')) === 'settings_only';

        $stats = [
            'created'    => 0,
            'updated'    => 0,
            'skipped'    => 0,
            'provenance' => 0,
        ];

        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start snapshot import transaction.');
        }

        try {
            // 1. Website settings (always apply fail-closed locks via WebsiteSettingsService)
            if (isset($data['settings']) && is_array($data['settings'])) {
                $wsSvc = new WebsiteSettingsService($this->db);
                foreach ($data['settings'] as $sRow) {
                    $key = trim((string) ($sRow['setting_key'] ?? ''));
                    if ($key !== 'site_config_v1') {
                        $stats['skipped']++;
                        continue;
                    }
                    $json = $sRow['setting_json'] ?? [];
                    if (is_string($json)) {
                        $json = json_decode($json, true) ?: [];
                    }
                    if (! is_array($json)) {
                        continue;
                    }
                    $wsSvc->saveSiteConfig($json, $actorId);
                    $stats['updated']++;
                }
            }

            if (! $settingsOnly) {
                // 2. Spaces (safe fields, keyed by slug)
                if (isset($data['spaces']) && is_array($data['spaces'])) {
                    $this->upsertCollection(
                        'spaces',
                        'slug',
                        ['space_no', 'name_en', 'name_th', 'theme', 'short_desc_en', 'short_desc_th', 'full_desc_en', 'full_desc_th', 'address', 'opening_hours', 'contact_phone', 'contact_email', 'line_handle', 'is_open', 'display_order'],
                        $data['spaces'],
                        'space_code',
                        'SPC-',
                        $batchUid,
                        $actorId,
                        $now,
                        $canProvenance,
                        $stats
                    );
                }

                // 3. Artists (safe fields, keyed by slug)
                if (isset($data['artists']) && is_array($data['artists'])) {
                    $this->upsertCollection(
                        'artists',
                        'slug',
                        ['name_en', 'name_th', 'alias', 'specialty', 'nationality', 'based_in', 'artistic_style', 'short_bio_en', 'short_bio_th', 'bio_en', 'bio_th', 'statement_en', 'statement_th', 'show_in_shop', 'is_featured', 'is_published', 'is_archived', 'display_order'],
                        $data['artists'],
                        'artist_code',
                        'ART-',
                        $batchUid,
                        $actorId,
                        $now,
                        $canProvenance,
                        $stats
                    );
                }

                // 4. Content Sections (keyed by section_key)
                if (isset($data['contentSections']) && is_array($data['contentSections'])) {
                    $this->upsertCollection(
                        'website_content_sections',
                        'section_key',
                        ['page_key', 'eyebrow_en', 'eyebrow_th', 'title_en', 'title_th', 'body_en', 'body_th', 'status', 'display_order'],
                        $data['contentSections'],
                        'section_key',
                        'SEC-',
                        $batchUid,
                        $actorId,
                        $now,
                        $canProvenance,
                        $stats
                    );
                }

                // 5. Journal Articles (keyed by slug)
                if (isset($data['journalArticles']) && is_array($data['journalArticles'])) {
                    $this->upsertCollection(
                        'journal_articles',
                        'slug',
                        ['pillar', 'title_en', 'title_th', 'author_name', 'excerpt_en', 'excerpt_th', 'content_en', 'content_th', 'cover_alt', 'image_credit', 'video_url', 'video_title', 'video_desc', 'social_caption', 'seo_title', 'og_title', 'meta_description', 'og_description', 'status', 'is_featured', 'display_order'],
                        $data['journalArticles'],
                        'article_code',
                        'JRN-',
                        $batchUid,
                        $actorId,
                        $now,
                        $canProvenance,
                        $stats
                    );
                }
            }

            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'data_portability',
                'entity_type' => 'snapshot_bundle',
                'entity_id'   => $batchUid,
                'action'      => 'import',
                'new_values'  => [
                    'exportMode'           => $decoded['exportMode'] ?? 'client_uat',
                    'importScope'          => $decoded['importScope'] ?? 'full_snapshot',
                    'stats'                => $stats,
                    'provenanceTableReady' => $canProvenance,
                ],
            ]);

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Snapshot import transaction failed and was rolled back.');
            }

            return [
                'batchUid'             => $batchUid,
                'stats'                => $stats,
                'provenanceTableReady' => $canProvenance,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Server-side SHA-256 media integrity and reference audit.
     *
     * @return array<string, mixed>
     */
    public function runMediaAudit(int $actorId): array
    {
        $assets = $this->db->table('media_assets')
            ->select('id, media_uid, storage_key, sha256_hash, byte_size, original_filename')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $uploadRoot = realpath(WRITEPATH . 'uploads');
        $refCounts = [];
        $refQueries = [
            ['artists', 'portrait_media_id'],
            ['artist_gallery_images', 'media_id'],
            ['artworks', 'main_media_id'],
            ['artwork_images', 'media_id'],
            ['exhibitions', 'cover_media_id'],
            ['journal_articles', 'cover_media_id'],
            ['journal_articles', 'og_media_id'],
            ['journal_images', 'media_id'],
            ['spaces', 'hero_media_id'],
            ['space_media', 'media_id'],
            ['website_content_sections', 'hero_media_id'],
        ];

        $totalReferences = 0;
        foreach ($refQueries as [$table, $col]) {
            $rows = $this->db->table($table)
                ->select("{$col} AS mid, COUNT(*) AS c")
                ->where("{$col} IS NOT NULL", null, false)
                ->groupBy($col)
                ->get()
                ->getResultArray();
            foreach ($rows as $r) {
                $mid = (int) ($r['mid'] ?? 0);
                $cnt = (int) ($r['c'] ?? 0);
                if ($mid > 0) {
                    $refCounts[$mid] = ($refCounts[$mid] ?? 0) + $cnt;
                    $totalReferences += $cnt;
                }
            }
        }

        $verified = 0;
        $missing = 0;
        $mismatches = 0;
        $sharedIds = [];
        $unreferencedIds = [];
        $issues = [];

        foreach ($assets as $asset) {
            $id = (int) $asset['id'];
            $uid = (string) $asset['media_uid'];
            $expectedSha = strtolower((string) ($asset['sha256_hash'] ?? ''));
            $relKey = str_replace(['\\', "\0"], ['/', ''], (string) ($asset['storage_key'] ?? ''));
            $fullPath = ($uploadRoot !== false && $relKey !== '') ? realpath($uploadRoot . DIRECTORY_SEPARATOR . $relKey) : false;

            if ($fullPath === false || $uploadRoot === false || ! str_starts_with($fullPath, $uploadRoot) || ! is_file($fullPath)) {
                $missing++;
                if (count($issues) < 50) {
                    $issues[] = ['media_uid' => $uid, 'type' => 'MISSING_FILE', 'detail' => $relKey];
                }
            } else {
                $actualSha = strtolower((string) hash_file('sha256', $fullPath));
                if ($expectedSha !== '' && hash_equals($expectedSha, $actualSha)) {
                    $verified++;
                } else {
                    $mismatches++;
                    if (count($issues) < 50) {
                        $issues[] = ['media_uid' => $uid, 'type' => 'SHA256_MISMATCH', 'detail' => $relKey];
                    }
                }
            }

            $rc = (int) ($refCounts[$id] ?? 0);
            if ($rc > 1) {
                $sharedIds[] = $uid;
            } elseif ($rc === 0) {
                $unreferencedIds[] = $uid;
            }
        }

        $result = [
            'totalMediaRecords'    => count($assets),
            'verifiedSha256Count'  => $verified,
            'missingFilesCount'    => $missing,
            'sha256MismatchCount'  => $mismatches,
            'totalReferences'      => $totalReferences,
            'sharedMediaIds'       => $sharedIds,
            'unreferencedMediaIds' => $unreferencedIds,
            'issues'               => $issues,
            'auditedAt'            => gmdate('Y-m-d\TH:i:s\Z'),
        ];

        $this->audit->record($this->db, [
            'actor_id'    => $actorId,
            'actor_type'  => 'admin_user',
            'module'      => 'data_portability',
            'entity_type' => 'media_audit',
            'entity_id'   => 'AUD-' . strtoupper(bin2hex(random_bytes(4))),
            'action'      => 'media_audit',
            'new_values'  => [
                'total'      => count($assets),
                'verified'   => $verified,
                'missing'    => $missing,
                'mismatches' => $mismatches,
            ],
        ]);

        return $result;
    }

    /**
     * @param list<string> $allowedFields
     * @param array<int, mixed> $rows
     * @param array<string, int> $stats
     */
    private function upsertCollection(
        string $table,
        string $uniqueKey,
        array $allowedFields,
        array $rows,
        string $codeField,
        string $codePrefix,
        string $batchUid,
        int $actorId,
        string $now,
        bool $canProvenance,
        array &$stats
    ): void {
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $kVal = trim((string) ($row[$uniqueKey] ?? ''));
            if ($kVal === '') {
                $stats['skipped']++;
                continue;
            }
            $payload = [];
            foreach ($allowedFields as $f) {
                if (array_key_exists($f, $row)) {
                    $payload[$f] = $row[$f];
                }
            }
            $existing = $this->db->table($table)->where($uniqueKey, $kVal)->get()->getRowArray();
            if ($existing) {
                $targetId = (int) $existing['id'];
                if ($payload !== []) {
                    $this->db->table($table)->where('id', $targetId)->update($payload + ['updated_by' => $actorId, 'updated_at' => $now]);
                }
                $stats['updated']++;
            } else {
                $payload[$uniqueKey] = $kVal;
                if ($codeField !== $uniqueKey && empty($payload[$codeField])) {
                    $payload[$codeField] = $codePrefix . strtoupper(bin2hex(random_bytes(4)));
                }
                $payload['created_by'] = $actorId;
                $payload['created_at'] = $now;
                $this->db->table($table)->insert($payload);
                $targetId = (int) $this->db->insertID();
                $stats['created']++;
            }

            if ($canProvenance && $targetId > 0) {
                $legacyId = (string) ($row[$codeField] ?? $kVal);
                $provExists = $this->db->table('migration_provenance')->where([
                    'source_system' => 'ci4_snapshot_import',
                    'entity_type'   => $table,
                    'legacy_id'     => $legacyId,
                ])->countAllResults();
                if ($provExists === 0) {
                    $this->db->table('migration_provenance')->insert([
                        'batch_uid'     => $batchUid,
                        'source_system' => 'ci4_snapshot_import',
                        'entity_type'   => $table,
                        'legacy_id'     => $legacyId,
                        'target_id'     => $targetId,
                        'imported_at'   => $now,
                        'imported_by'   => $actorId,
                        'metadata_note' => 'Imported via Back Office Data Portability',
                    ]);
                    $stats['provenance']++;
                }
            }
        }
    }

    /**
     * Check information_schema privilege metadata first so a missing INSERT grant
     * on migration_provenance never poisons an active transaction.
     */
    private function canWriteProvenanceTable(): bool
    {
        try {
            $dbName = $this->db->getDatabase();
            $row = $this->db->query(
                "SELECT COUNT(*) AS c FROM information_schema.TABLE_PRIVILEGES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'migration_provenance' AND PRIVILEGE_TYPE IN ('INSERT', 'SELECT')",
                [$dbName]
            )->getRowArray();
            return ((int) ($row['c'] ?? 0)) >= 2;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function findForbiddenKey(array $arr): ?string
    {
        foreach ($arr as $k => $v) {
            if (is_string($k) && in_array($k, self::FORBIDDEN_KEYS, true)) {
                return $k;
            }
            if (is_array($v)) {
                $found = $this->findForbiddenKey($v);
                if ($found !== null) {
                    return $found;
                }
            }
        }
        return null;
    }
}

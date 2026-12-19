<?php

/**
 * Idempotent, Transactional Owner Media Import Tool (SG-CI4-P07A — CF-03).
 * - Verifies target DB, port, and migration principal.
 * - Validates JSON bundle, MIME via finfo, and SHA-256.
 * - Verifies existing physical file on disk before deduplication.
 * - Wraps media_assets + audit_logs + migration_provenance in a single transaction
 *   with compensating filesystem cleanup on failure.
 *
 * Usage:
 *   php tools/ci4/import_owner_media.php --group=migration_dev --confirm-db=space_gallery_dev --bundle="C:\path\to\bundle.json" [--dry-run]
 */

$root = dirname(__DIR__, 2);
define('FCPATH', $root . '/public/');
if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'production');
}
chdir(FCPATH);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);

$opts = getopt('', ['group:', 'confirm-db:', 'bundle:', 'dry-run', 'force-fail']);
$group = trim((string) ($opts['group'] ?? ''));
$confirmDb = trim((string) ($opts['confirm-db'] ?? ''));
$bundlePath = trim((string) ($opts['bundle'] ?? ''));
$dryRun = isset($opts['dry-run']);
$forceFail = isset($opts['force-fail']);

$allowed = [
    'migration_test' => ['db' => 'space_gallery_test', 'user' => 'sg_test_migrator@127.0.0.1'],
    'migration_dev'  => ['db' => 'space_gallery_dev',  'user' => 'sg_migrator@127.0.0.1'],
];
if (! isset($allowed[$group]) || $allowed[$group]['db'] !== $confirmDb || $bundlePath === '' || ! is_file($bundlePath)) {
    fwrite(STDERR, "Usage: --group=migration_dev|migration_test --confirm-db=... --bundle=/path/to/bundle.json [--dry-run]\n");
    exit(1);
}
if ($forceFail && ($group !== 'migration_test' || $confirmDb !== 'space_gallery_test')) {
    fwrite(STDERR, "IMPORT_REJECTED: --force-fail is restricted to migration_test/space_gallery_test.\n");
    exit(1);
}

$data = json_decode((string) file_get_contents($bundlePath), true);
if (! is_array($data)) {
    fwrite(STDERR, "IMPORT_REJECTED: Invalid JSON bundle.\n");
    exit(1);
}

$db = \Config\Database::connect($group, false);
$db->initialize();
$meta = $db->query('SELECT DATABASE() AS d, CURRENT_USER() AS u, @@port AS p')->getRowArray();
if (($meta['d'] ?? '') !== $confirmDb || ($meta['u'] ?? '') !== $allowed[$group]['user'] || (int) ($meta['p'] ?? 0) !== 3307) {
    fwrite(STDERR, "IMPORT_REJECTED: Target DB/principal/port guard mismatch.\n");
    exit(1);
}

$sys = $db->table('users')->where('actor_code', 'sys-migration')->get()->getRowArray();
if (! $sys) {
    fwrite(STDERR, "IMPORT_FAILED: Missing sys-migration actor.\n");
    exit(1);
}
$actorId = (int) $sys['id'];

$mediaList = $data['media'] ?? $data['media_assets'] ?? [];
$imported = 0;
$skipped = 0;
$invalid = 0;

foreach ($mediaList as $idx => $item) {
    $b64 = (string) ($item['dataUrl'] ?? $item['base64'] ?? '');
    if ($b64 === '' || ! str_contains($b64, 'base64,')) {
        $invalid++;
        continue;
    }
    [, $encoded] = explode('base64,', $b64, 2);
    $binary = base64_decode($encoded, true);
    if ($binary === false || $binary === '') {
        $invalid++;
        continue;
    }

    $sha256 = hash('sha256', $binary);
    $existing = $db->table('media_assets')->where('sha256_hash', $sha256)->get()->getRowArray();
    if ($existing) {
        $existingPath = WRITEPATH . 'uploads/' . $existing['storage_key'];
        if (is_file($existingPath) && hash_file('sha256', $existingPath) === $sha256) {
            $skipped++;
            continue;
        }
    }

    $finfo = new \finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->buffer($binary);
    $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (! isset($extMap[$mime])) {
        $invalid++;
        continue;
    }

    if ($dryRun) {
        $imported++;
        continue;
    }

    $subDir = gmdate('Y/m');
    $storageDir = WRITEPATH . 'uploads/media/' . $subDir;
    if (! is_dir($storageDir) && ! mkdir($storageDir, 0750, true) && ! is_dir($storageDir)) {
        fwrite(STDERR, "IMPORT_FAILED: Cannot create storage directory.\n");
        exit(1);
    }
    $randName = bin2hex(random_bytes(16)) . '.' . $extMap[$mime];
    $storageKey = 'media/' . $subDir . '/' . $randName;
    $destPath = WRITEPATH . 'uploads/' . $storageKey;
    $sourceRef = substr((string) ($item['id'] ?? $item['name'] ?? ('item-' . $idx)), 0, 120);

    if (! $db->transBegin()) {
        fwrite(STDERR, "IMPORT_FAILED: Unable to start DB transaction.\n");
        exit(1);
    }

    try {
        if (file_put_contents($destPath, $binary) === false) {
            throw new \RuntimeException('Failed to write binary media file.');
        }
        $now = gmdate('Y-m-d H:i:s') . '.000000';
        $mediaUid = 'med-' . bin2hex(random_bytes(10));
        $okMed = $db->table('media_assets')->insert([
            'media_uid'         => $mediaUid,
            'storage_driver'    => 'local_private',
            'storage_key'       => $storageKey,
            'original_filename' => substr(preg_replace('/[^A-Za-z0-9._-]/', '_', (string) ($item['name'] ?? 'owner-import.' . $extMap[$mime])), 0, 255),
            'mime_type'         => $mime,
            'byte_size'         => strlen($binary),
            'sha256_hash'       => $sha256,
            'visibility'        => 'private',
            'uploaded_by'       => $actorId,
            'created_by'        => $actorId,
            'created_at'        => $now,
            'updated_by'        => null,
            'updated_at'        => null,
        ]);
        if ($okMed === false) {
            throw new \RuntimeException('Failed to insert media_assets row.');
        }
        $mediaId = (int) $db->insertID();

        if ($forceFail) {
            throw new \RuntimeException('Forced import rollback test (CF-03).');
        }

        $okProv = $db->table('migration_provenance')->insert([
            'batch_uid'     => 'imp-' . bin2hex(random_bytes(8)),
            'source_system' => 'owner_uat_bundle',
            'entity_type'   => 'media_assets',
            'legacy_id'     => $sourceRef,
            'target_id'     => $mediaId,
            'imported_at'   => $now,
            'imported_by'   => $actorId,
            'metadata_note' => 'sha256=' . $sha256,
        ]);
        $okAud = $db->table('audit_logs')->insert([
            'actor_id'          => $actorId,
            'actor_type'        => 'migration',
            'module'            => 'media',
            'entity_type'       => 'media_assets',
            'entity_id'         => $mediaUid,
            'action'            => 'import_owner_media',
            'event_timestamp'   => $now,
            'old_values'        => null,
            'new_values'        => json_encode(['media_uid' => $mediaUid, 'sha256_hash' => $sha256, 'source_ref' => $sourceRef]),
            'correlation_id'    => bin2hex(random_bytes(16)),
            'transaction_id'    => bin2hex(random_bytes(16)),
            'source_provenance' => 'import_owner_media_cli',
        ]);
        if ($okProv === false || $okAud === false || $db->transStatus() === false || ! $db->transCommit()) {
            throw new \RuntimeException('Transaction commit failed.');
        }
        $imported++;
    } catch (\Throwable $e) {
        $db->transRollback();
        if (is_file($destPath)) {
            @unlink($destPath);
        }
        fwrite(STDERR, 'IMPORT_ROLLED_BACK: ' . $e->getMessage() . "\n");
        exit(1);
    }
}

echo sprintf("OWNER_MEDIA_IMPORT: dry_run=%s imported=%d skipped_existing=%d unavailable_or_invalid=%d\n", $dryRun ? 'YES' : 'NO', $imported, $skipped, $invalid);
exit(0);

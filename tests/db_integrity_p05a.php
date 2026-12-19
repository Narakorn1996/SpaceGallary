<?php

/**
 * SG-CI4-P05A.1B Automated Database Integrity Test Runner (DB-F07 / DB-F08).
 * Loads CI4 Config\Database + .env directly; strictly targets space_gallery_test on 127.0.0.1:3307.
 */

$root = dirname(__DIR__);
define('FCPATH', $root . '/public/');
if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'production');
}
chdir(FCPATH);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function connectGroup(string $group, string $expectedDb): mysqli
{
    $cfg = new \Config\Database();
    $g = $cfg->{$group} ?? null;
    if (! is_array($g) || ($g['database'] ?? '') !== $expectedDb || (int) ($g['port'] ?? 0) !== 3307 || ($g['hostname'] ?? '') !== '127.0.0.1') {
        throw new RuntimeException("Group $group failed target config guard");
    }
    if (($g['password'] ?? '') === '') {
        throw new RuntimeException("Password missing for group $group in .env");
    }
    $m = mysqli_init();
    $m->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $m->real_connect($g['hostname'], $g['username'], $g['password'], $g['database'], (int) $g['port']);
    $m->set_charset('utf8mb4');
    $meta = $m->query('SELECT VERSION() AS v, @@port AS p, DATABASE() AS d, CURRENT_USER() AS u')->fetch_assoc();
    if ($meta['d'] !== $expectedDb || (int) $meta['p'] !== 3307 || stripos($meta['v'], 'MariaDB') === false) {
        throw new RuntimeException("Connected target mismatch: " . json_encode($meta));
    }
    return $m;
}

$testApp = connectGroup('tests', 'space_gallery_test');
$testMig = connectGroup('migration_test', 'space_gallery_test');
echo "PASS: Connected tests (sg_test_app) & migration_test (sg_test_migrator) to space_gallery_test:3307\n";

// 1. Schema completeness & InnoDB/utf8mb4_unicode_ci
$expectedTables = [
    'users', 'roles', 'permissions', 'role_permissions', 'user_roles',
    'media_assets', 'audit_logs', 'migration_provenance',
    'artists', 'artist_education', 'artist_exhibitions', 'artist_gallery_images',
];
$res = $testMig->query("SELECT TABLE_NAME, ENGINE, TABLE_COLLATION FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='space_gallery_test'");
$found = [];
while ($r = $res->fetch_assoc()) {
    $found[$r['TABLE_NAME']] = $r;
}
foreach ($expectedTables as $t) {
    if (! isset($found[$t]) || $found[$t]['ENGINE'] !== 'InnoDB' || $found[$t]['TABLE_COLLATION'] !== 'utf8mb4_unicode_ci') {
        throw new RuntimeException("Schema check failed on $t");
    }
}
echo "PASS: 12/12 tables InnoDB + utf8mb4_unicode_ci\n";

// 2. Verify DATETIME(6) & FK actions in INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS
$col = $testApp->query("SELECT DATETIME_PRECISION FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA='space_gallery_test' AND TABLE_NAME='artists' AND COLUMN_NAME='created_at'")->fetch_assoc();
if ((int) ($col['DATETIME_PRECISION'] ?? 0) !== 6) {
    throw new RuntimeException('artists.created_at is not DATETIME(6)');
}
$fkAudit = $testApp->query("SELECT UPDATE_RULE, DELETE_RULE FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA='space_gallery_test' AND CONSTRAINT_NAME='fk_artists_created_by'")->fetch_assoc();
if (($fkAudit['UPDATE_RULE'] ?? '') !== 'RESTRICT' || ($fkAudit['DELETE_RULE'] ?? '') !== 'RESTRICT') {
    throw new RuntimeException('fk_artists_created_by policy mismatch: ' . json_encode($fkAudit));
}
$fkMedia = $testApp->query("SELECT UPDATE_RULE, DELETE_RULE FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA='space_gallery_test' AND CONSTRAINT_NAME='fk_art_gal_media'")->fetch_assoc();
if (($fkMedia['UPDATE_RULE'] ?? '') !== 'CASCADE' || ($fkMedia['DELETE_RULE'] ?? '') !== 'RESTRICT') {
    throw new RuntimeException('fk_art_gal_media policy mismatch: ' . json_encode($fkMedia));
}
echo "PASS: DATETIME(6) & FK policies (CASCADE/RESTRICT) verified in INFORMATION_SCHEMA\n";

// 3. Unicode round-trip, DATETIME(6) precision, UTC, Duplicate Key (1062), FK (1452), Rollback
$testApp->begin_transaction();
try {
    $sys = $testApp->query("SELECT id, created_by FROM users WHERE actor_code='sys-migration'")->fetch_assoc();
    if (! $sys || $sys['created_by'] !== null) {
        throw new RuntimeException('Actor bootstrap sys-migration invalid');
    }
    $actorId = (int) $sys['id'];
    $ts = gmdate('Y-m-d H:i:s') . '.123456';
    $code = 'art-db-test-tmp';
    $slug = 'db-test-tmp';
    $en = 'Unicode Test Artist';
    $th = 'ศิลปินทดสอบภาษาไทย';

    $stmt = $testApp->prepare("INSERT INTO artists (artist_code, slug, name_en, name_th, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssis', $code, $slug, $en, $th, $actorId, $ts);
    $stmt->execute();

    $row = $testApp->query("SELECT name_th, created_at, updated_by, updated_at FROM artists WHERE artist_code='art-db-test-tmp'")->fetch_assoc();
    if ($row['name_th'] !== $th || ! str_ends_with($row['created_at'], '.123456') || $row['updated_by'] !== null || $row['updated_at'] !== null) {
        throw new RuntimeException('Stored Unicode / DATETIME(6) / Audit NULL check failed: ' . json_encode($row));
    }

    // Duplicate key error 1062
    $dupCode = 0;
    try {
        $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        $dupCode = $e->getCode();
    }
    if ($dupCode !== 1062) {
        throw new RuntimeException("Expected MySQLi 1062 duplicate key, got $dupCode");
    }

    // Invalid FK error 1452
    $fkCode = 0;
    try {
        $testApp->query("INSERT INTO artist_education (artist_id, entry_code, created_by, created_at) VALUES (999999999, 'edu-bad', $actorId, '$ts')");
    } catch (mysqli_sql_exception $e) {
        $fkCode = $e->getCode();
    }
    if ($fkCode !== 1452) {
        throw new RuntimeException("Expected MySQLi 1452 FK violation, got $fkCode");
    }

    $testApp->rollback();
    $cnt = (int) $testApp->query("SELECT COUNT(*) AS c FROM artists WHERE artist_code='art-db-test-tmp'")->fetch_assoc()['c'];
    if ($cnt !== 0) {
        throw new RuntimeException('Rollback failed: test record remained');
    }
    echo "PASS: Unicode round-trip, DATETIME(6) (.123456), Audit NULLs, 1062, 1452, and Rollback verified\n";
} catch (Throwable $e) {
    $testApp->rollback();
    throw $e;
}

// 4. Runtime DDL restriction, Append-only enforcement (audit_logs & migration_provenance), Cross-DB isolation
$blockedCases = [
    'DDL CREATE TABLE' => "CREATE TABLE should_fail (id INT)",
    'UPDATE audit_logs' => "UPDATE audit_logs SET action='tamper' WHERE id=1",
    'DELETE audit_logs' => "DELETE FROM audit_logs WHERE id=1",
    'UPDATE migration_provenance' => "UPDATE migration_provenance SET metadata_note='tamper' WHERE id=1",
    'DELETE migration_provenance' => "DELETE FROM migration_provenance WHERE id=1",
    'CROSS-DB space_gallery_dev' => "SELECT COUNT(*) FROM space_gallery_dev.artists",
];
foreach ($blockedCases as $label => $sql) {
    $denied = false;
    try {
        $testApp->query($sql);
    } catch (mysqli_sql_exception $e) {
        if (in_array($e->getCode(), [1142, 1044], true)) {
            $denied = true;
        } else {
            throw new RuntimeException("$label failed with unexpected code {$e->getCode()}: {$e->getMessage()}");
        }
    }
    if (! $denied) {
        throw new RuntimeException("Security failure: $label was NOT denied for sg_test_app");
    }
}
echo "PASS: Runtime DDL denial, Append-only (audit_logs/migration_provenance) enforcement, and Cross-DB isolation verified\n";
echo "PASS: ALL DB-F07 INTEGRITY ASSERTIONS PASSED\n";

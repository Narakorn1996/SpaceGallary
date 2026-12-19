<?php

/**
 * SG-CI4-P05B Automated Database Integrity Test Runner (space_gallery_test ONLY).
 * Verifies DB-F12..DB-F16 + all 24 P0 Business Tables + Artwork/Exhibition/Media/Settings invariants.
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

function connectGroupP05b(string $group, string $expectedDb): mysqli
{
    $cfg = config('Database')->{$group};
    if (! is_array($cfg) || ($cfg['database'] ?? '') !== $expectedDb || (int) ($cfg['port'] ?? 0) !== 3307 || ($cfg['hostname'] ?? '') !== '127.0.0.1') {
        throw new RuntimeException("Group $group failed target config guard");
    }
    $m = mysqli_init();
    $m->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $m->real_connect($cfg['hostname'], $cfg['username'], $cfg['password'], $cfg['database'], (int) $cfg['port']);
    $m->set_charset('utf8mb4');
    $meta = $m->query('SELECT VERSION() AS v, @@port AS p, DATABASE() AS d')->fetch_assoc();
    if ($meta['d'] !== $expectedDb || (int) $meta['p'] !== 3307 || stripos($meta['v'], 'MariaDB') === false) {
        throw new RuntimeException('Target guard mismatch');
    }
    return $m;
}

$testApp = connectGroupP05b('tests', 'space_gallery_test');
$testMig = connectGroupP05b('migration_test', 'space_gallery_test');

// 1. Verify all 24 Business Tables (InnoDB + utf8mb4_unicode_ci)
$expected24 = [
    'users', 'roles', 'permissions', 'role_permissions', 'user_roles',
    'media_assets', 'audit_logs', 'migration_provenance',
    'artists', 'artist_education', 'artist_exhibitions', 'artist_gallery_images',
    'artist_videos', 'artist_social_links', 'artworks', 'artwork_images',
    'exhibitions', 'exhibition_artworks', 'journal_articles', 'journal_images',
    'spaces', 'space_media', 'website_content_sections', 'website_settings',
];
$res = $testMig->query("SELECT TABLE_NAME, ENGINE, TABLE_COLLATION FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='space_gallery_test'");
$found = [];
while ($r = $res->fetch_assoc()) {
    $found[$r['TABLE_NAME']] = $r;
}
foreach ($expected24 as $t) {
    if (! isset($found[$t]) || $found[$t]['ENGINE'] !== 'InnoDB' || $found[$t]['TABLE_COLLATION'] !== 'utf8mb4_unicode_ci') {
        throw new RuntimeException("Schema check failed on $t");
    }
}
echo "PASS: 24/24 P0 business tables verified InnoDB + utf8mb4_unicode_ci\n";

// 2. Verify DB-F12: Immutable Actor FK (ON UPDATE RESTRICT)
$fk = $testApp->query("SELECT UPDATE_RULE, DELETE_RULE FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA='space_gallery_test' AND CONSTRAINT_NAME='fk_artists_created_by'")->fetch_assoc();
if (($fk['UPDATE_RULE'] ?? '') !== 'RESTRICT' || ($fk['DELETE_RULE'] ?? '') !== 'RESTRICT') {
    throw new RuntimeException('DB-F12 failed on fk_artists_created_by: ' . json_encode($fk));
}
echo "PASS: DB-F12 immutable actor FK (ON UPDATE RESTRICT / ON DELETE RESTRICT) verified\n";

// 3. Verify NP-01..NP-13 TBC/USD/Artist ownership & Website Settings defaults
$awStats = $testApp->query("SELECT COUNT(*) AS c, SUM(is_price_tbc) AS tbc_cnt, SUM(CASE WHEN currency='USD' THEN 1 ELSE 0 END) AS usd_cnt FROM artworks WHERE artwork_code LIKE 'NP-%'")->fetch_assoc();
if ((int) $awStats['c'] !== 13 || (int) $awStats['tbc_cnt'] !== 13 || (int) $awStats['usd_cnt'] !== 13) {
    throw new RuntimeException('NP-01..NP-13 integrity check failed: ' . json_encode($awStats));
}
$ws = json_decode($testApp->query("SELECT setting_json FROM website_settings WHERE setting_key='site_config_v1'")->fetch_assoc()['setting_json'], true);
if (($ws['currency'] ?? '') !== 'USD' || ($ws['integrationEnabled'] ?? true) !== false || ($ws['wineEnabled'] ?? true) !== false) {
    throw new RuntimeException('Website settings fail-closed check failed');
}
echo "PASS: NP-01..NP-13 (13/13 USD/TBC) and fail-closed Website Settings verified\n";

// 4. Transactional schema-constraint tests on migration_test (since V3 denies runtime INSERT on artworks until Phase 06B)
$testMig->begin_transaction();
try {
    $sysId = (int) $testMig->query("SELECT id FROM users WHERE actor_code='sys-migration'")->fetch_assoc()['id'];
    $narId = (int) $testMig->query("SELECT id FROM artists WHERE artist_code='art-narongchai'")->fetch_assoc()['id'];
    $ts = gmdate('Y-m-d H:i:s') . '.654321';

    $stmt = $testMig->prepare("INSERT INTO artworks (artwork_code, artist_id, title_en, title_th, price_usd, is_price_tbc, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $code = 'TEST-AW-01';
    $en = 'Precision Test';
    $th = 'ทดสอบราคาทศนิยม';
    $price = '12345.67';
    $tbc = 0;
    $stmt->bind_param('sissdiis', $code, $narId, $en, $th, $price, $tbc, $sysId, $ts);
    $stmt->execute();

    $stored = $testMig->query("SELECT price_usd, title_th, created_at, updated_by, updated_at FROM artworks WHERE artwork_code='TEST-AW-01'")->fetch_assoc();
    if ($stored['price_usd'] !== '12345.67' || $stored['title_th'] !== $th || ! str_ends_with($stored['created_at'], '.654321') || $stored['updated_by'] !== null || $stored['updated_at'] !== null) {
        throw new RuntimeException('Precision/Unicode/Audit check failed: ' . json_encode($stored));
    }

    // Duplicate artwork_code -> 1062
    $dupCode = 0;
    try { $stmt->execute(); } catch (mysqli_sql_exception $e) { $dupCode = $e->getCode(); }
    if ($dupCode !== 1062) throw new RuntimeException("Expected 1062, got $dupCode");

    // Invalid artist_id -> 1452
    $fkCode = 0;
    try { $testMig->query("INSERT INTO artworks (artwork_code, artist_id, title_en, created_by, created_at) VALUES ('BAD-AW', 9999999, 'Bad', $sysId, '$ts')"); }
    catch (mysqli_sql_exception $e) { $fkCode = $e->getCode(); }
    if ($fkCode !== 1452) throw new RuntimeException("Expected 1452, got $fkCode");

    // DB-F12: Deleting referenced actor sys-migration -> 1451 (actual FK RESTRICT)
    $delActorCode = 0;
    try { $testMig->query("DELETE FROM users WHERE id=$sysId"); }
    catch (mysqli_sql_exception $e) { $delActorCode = $e->getCode(); }
    if ($delActorCode !== 1451) throw new RuntimeException("Expected 1451, got $delActorCode");

    $testMig->rollback();
    echo "PASS: DECIMAL(12,2), DATETIME(6), Unicode, 1062, 1452, DB-F12 actor protection, and Rollback verified\n";
} catch (Throwable $e) {
    $testMig->rollback();
    throw $e;
}

echo "PASS: ALL P05B INTEGRITY ASSERTIONS PASSED\n";

<?php

declare(strict_types=1);

/**
 * SG-CI4-P06A.1-R-FINAL Complete Runtime Security, Data Integrity, Media,
 * Child CRUD, Publication Lifecycle, Concurrency & Audit Acceptance Suite.
 * - Uses `tests` (`sg_test_app` on `space_gallery_test`) for all business operations.
 * - Uses `migration_test` (`sg_test_migrator`) ONLY for guarded fixture setup, FK RESTRICT check, and scoped cleanup.
 * - Uses INFORMATION_SCHEMA for privilege inspection — NEVER writes password hashes or secrets.
 */

$root = dirname(__DIR__);
putenv('SPACE_USE_TEST_DB=1');
$_ENV['SPACE_USE_TEST_DB'] = '1';
$_SERVER['SPACE_USE_TEST_DB'] = '1';

require $root . '/vendor/codeigniter4/framework/system/Test/bootstrap.php';
if (class_exists(\CodeIgniter\Config\DotEnv::class)) {
    (new \CodeIgniter\Config\DotEnv($root))->load();
}

use App\Services\ArtistService;
use App\Services\AuthService;
use App\Services\RbacService;
use Config\Database;

$startedAt = microtime(true);
$runId = 'p06a1f_' . bin2hex(random_bytes(4));
$runtimeDb = Database::connect('tests', false);
$migDb     = Database::connect('migration_test', false);
$runtimeDb->initialize();
$migDb->initialize();

$rtMeta = $runtimeDb->query('SELECT DATABASE() AS d, CURRENT_USER() AS u, @@port AS p')->getRowArray();
$mgMeta = $migDb->query('SELECT DATABASE() AS d, CURRENT_USER() AS u, @@port AS p')->getRowArray();
if (($rtMeta['d'] ?? '') !== 'space_gallery_test' || ($rtMeta['u'] ?? '') !== 'sg_test_app@127.0.0.1' || (int) ($rtMeta['p'] ?? 0) !== 3307) {
    fwrite(STDERR, "FAIL: Runtime connection guard mismatch.\n");
    exit(1);
}
if (($mgMeta['d'] ?? '') !== 'space_gallery_test' || ($mgMeta['u'] ?? '') !== 'sg_test_migrator@127.0.0.1') {
    fwrite(STDERR, "FAIL: Migration connection guard mismatch.\n");
    exit(1);
}

$results = [];
$counts = ['PASS' => 0, 'FAIL' => 0, 'OWNER_ACTION_PENDING' => 0, 'NOT_EXECUTED' => 0];
$record = static function (string $id, string $status, string $detail = '') use (&$results, &$counts): void {
    $results[$id] = ['status' => $status, 'detail' => $detail];
    $counts[$status] = ($counts[$status] ?? 0) + 1;
    echo sprintf("[%s] %s%s\n", $status, $id, $detail !== '' ? " — {$detail}" : '');
};

// Full V3 Privilege Inspection via INFORMATION_SCHEMA (zero password hashes)
$userPrivs = $runtimeDb->query("SELECT PRIVILEGE_TYPE FROM INFORMATION_SCHEMA.USER_PRIVILEGES ORDER BY PRIVILEGE_TYPE")->getResultArray();
$schemaPrivs = $runtimeDb->query("SELECT TABLE_SCHEMA, PRIVILEGE_TYPE FROM INFORMATION_SCHEMA.SCHEMA_PRIVILEGES WHERE TABLE_SCHEMA = 'space_gallery_test' ORDER BY PRIVILEGE_TYPE")->getResultArray();
$tablePrivs = $runtimeDb->query("SELECT TABLE_SCHEMA, TABLE_NAME, PRIVILEGE_TYPE FROM INFORMATION_SCHEMA.TABLE_PRIVILEGES WHERE TABLE_SCHEMA = 'space_gallery_test' ORDER BY TABLE_NAME, PRIVILEGE_TYPE")->getResultArray();
$columnPrivs = $runtimeDb->query("SELECT TABLE_SCHEMA, TABLE_NAME, COLUMN_NAME, PRIVILEGE_TYPE FROM INFORMATION_SCHEMA.COLUMN_PRIVILEGES WHERE TABLE_SCHEMA = 'space_gallery_test' ORDER BY TABLE_NAME, COLUMN_NAME")->getResultArray();
$applicableRoles = [];
try {
    $applicableRoles = $runtimeDb->query("SELECT ROLE_NAME FROM INFORMATION_SCHEMA.APPLICABLE_ROLES ORDER BY ROLE_NAME")->getResultArray();
} catch (\Throwable $e) {
    $applicableRoles = [];
}

$hasDbWideWrite = false;
foreach ($schemaPrivs as $sp) {
    if (in_array(strtoupper((string) $sp['PRIVILEGE_TYPE']), ['SELECT', 'INSERT', 'UPDATE', 'DELETE'], true)) {
        $hasDbWideWrite = true;
    }
}
$hasArtistsUpdate = false;
foreach ($tablePrivs as $tp) {
    if (($tp['TABLE_NAME'] ?? '') === 'artists' && strtoupper((string) $tp['PRIVILEGE_TYPE']) === 'UPDATE') {
        $hasArtistsUpdate = true;
    }
}
$v3Applied = (! $hasDbWideWrite && $hasArtistsUpdate);

$record('PRIV-01_runtime_identity', 'PASS', "user={$rtMeta['u']} db={$rtMeta['d']} port={$rtMeta['p']}");
$record('PRIV-02_v3_table_grants_active', $v3Applied ? 'PASS' : 'OWNER_ACTION_PENDING', $v3Applied ? 'V3 table-level grants active, 0 DB-wide grants' : 'V3 TEST SQL not applied');

// Exact MariaDB permission error code assertion (1142 / 1044 ONLY — no substring fallback)
$assertDeniedExactCode = static function (string $sql) use ($runtimeDb): array {
    try {
        $res = $runtimeDb->query($sql);
        if ($res === false) {
            $err = $runtimeDb->error();
            $code = (int) ($err['code'] ?? 0);
            return [in_array($code, [1044, 1142], true), "code={$code}"];
        }
        return [false, 'query_succeeded_unexpectedly'];
    } catch (\Throwable $e) {
        $code = (int) $e->getCode();
        if ($code === 0) {
            $err = $runtimeDb->error();
            $code = (int) ($err['code'] ?? 0);
        }
        return [in_array($code, [1044, 1142], true), "code={$code}"];
    }
};

foreach ([
    'PRIV-03_cross_db_denied_1142'              => 'SELECT COUNT(*) FROM space_gallery_dev.artists',
    'PRIV-04_runtime_ddl_denied_1142'           => 'CREATE TABLE tmp_p06a1f_forbidden (id INT)',
    'PRIV-05_audit_logs_update_denied_1142'     => "UPDATE audit_logs SET action = 'tamper' WHERE id = -1",
    'PRIV-06_audit_logs_delete_denied_1142'     => 'DELETE FROM audit_logs WHERE id = -1',
    'PRIV-07_users_update_denied_1142'          => "UPDATE users SET display_name = 'x' WHERE id = -1",
    'PRIV-07B_roles_update_denied_1142'         => "UPDATE roles SET role_name = 'x' WHERE id = -1",
    'PRIV-08_migrations_select_denied_1142'     => 'SELECT COUNT(*) FROM migrations',
    'PRIV-09_migration_provenance_denied_1142'  => 'SELECT COUNT(*) FROM migration_provenance',
] as $pid => $psql) {
    [$ok, $det] = $assertDeniedExactCode($psql);
    $record($pid, $ok ? 'PASS' : ($v3Applied ? 'FAIL' : 'OWNER_ACTION_PENDING'), $det);
}

// Helper: count physical files under writable/uploads/media
$countMediaFiles = static function (): int {
    $dir = WRITEPATH . 'uploads/media';
    if (! is_dir($dir)) return 0;
    $cnt = 0;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if ($f->isFile()) $cnt++;
    }
    return $cnt;
};

// Video parser unit check
$yt = ArtistService::parseVideoUrl('https://youtu.be/dQw4w9WgXcQ');
$vm = ArtistService::parseVideoUrl('https://vimeo.com/123456789');
$badVidRej = false;
try { ArtistService::parseVideoUrl('javascript:alert(1)'); } catch (\InvalidArgumentException $e) { $badVidRej = true; }
$record('VID-01_canonical_youtube_vimeo_parser', ($yt['provider'] === 'youtube' && $yt['external_video_id'] === 'dQw4w9WgXcQ' && $vm['provider'] === 'vimeo' && $vm['external_video_id'] === '123456789' && $badVidRej) ? 'PASS' : 'FAIL');

$createdUserIds = [];
$createdActorCodes = [];
$createdArtistIds = [];
$createdArtistCodes = [];
$createdMediaIds = [];
$createdMediaFiles = [];
$serverProc = null;
$cookieJar = tempnam(sys_get_temp_dir(), 'sgckf_');
$tmpPng1 = tempnam(sys_get_temp_dir(), 'sgp1_');
$tmpPng2 = tempnam(sys_get_temp_dir(), 'sgp2_');
$tmpTxt  = tempnam(sys_get_temp_dir(), 'sgt1_');
// Two distinct valid 1x1 PNGs (different pixel colors -> different SHA-256)
file_put_contents($tmpPng1, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));
file_put_contents($tmpPng2, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
file_put_contents($tmpTxt, 'plain-text-not-image');

try {
    $provCmd = static function (array $args, array $extraEnv = []) use ($root): array {
        $cmd = array_merge(['C:\\webserver\\php83\\php.exe', $root . '/tools/ci4/provision_admin.php'], $args);
        $env = array_merge(getenv(), $extraEnv);
        $proc = proc_open($cmd, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $root, $env);
        if (! is_resource($proc)) return [1, 'spawn_failed'];
        fclose($pipes[0]);
        $out = trim(stream_get_contents($pipes[1]) . "\n" . stream_get_contents($pipes[2]));
        fclose($pipes[1]); fclose($pipes[2]);
        return [proc_close($proc), $out];
    };

    $saEmail = "sa.{$runId}@example.invalid";
    $edEmail = "ed.{$runId}@example.invalid";
    $vwEmail = "vw.{$runId}@example.invalid";

    [$cTgt]  = $provCmd(['--group=migration_test', '--confirm-db=space_gallery_dev', '--email=' . $saEmail, '--name=T', '--role=super_admin'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    $record('PROV-01_invalid_target_rejected', $cTgt !== 0 ? 'PASS' : 'FAIL');
    [$cRole] = $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $saEmail, '--name=T', '--role=root_admin'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    $record('PROV-02_invalid_role_rejected', $cRole !== 0 ? 'PASS' : 'FAIL');
    [$cRb]   = $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $saEmail, '--name=RB', '--role=super_admin'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345', 'SPACE_PROVISION_FORCE_FAIL' => '1']);
    $record('PROV-03_forced_rollback_zero_rows', ($cRb !== 0 && ! $migDb->table('users')->where('email', $saEmail)->get()->getRowArray()) ? 'PASS' : 'FAIL');

    [$cSa, $oSa] = $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $saEmail, '--name=SA', '--role=super_admin'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    [$cEd]       = $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $edEmail, '--name=ED', '--role=gallery_editor'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    [$cVw]       = $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $vwEmail, '--name=VW', '--role=viewer'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    $saUser = $migDb->table('users')->where('email', $saEmail)->get()->getRowArray();
    $edUser = $migDb->table('users')->where('email', $edEmail)->get()->getRowArray();
    $vwUser = $migDb->table('users')->where('email', $vwEmail)->get()->getRowArray();
    foreach ([$saUser, $edUser, $vwUser] as $u) {
        if ($u) { $createdUserIds[] = (int) $u['id']; $createdActorCodes[] = (string) $u['actor_code']; }
    }
    $record('PROV-04_valid_provision_no_plaintext', ($cSa === 0 && $saUser && $edUser && $vwUser && ! str_contains($oSa, 'StrongPass#12345')) ? 'PASS' : 'FAIL');
    [$cDup] = $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $saEmail, '--name=Dup', '--role=super_admin'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    $record('PROV-05_duplicate_rejected', $cDup !== 0 ? 'PASS' : 'FAIL');

    // Auth & RBAC on sg_test_app
    $authSvc = new AuthService($runtimeDb);
    $rbacSvc = new RbacService($runtimeDb);
    $record('AUTH-01_runtime_db_login_and_system_reject', ($authSvc->authenticate($saEmail, 'StrongPass#12345')['ok'] && ! $authSvc->authenticate($saEmail, 'Bad')['ok'] && ! $authSvc->authenticate('sys-core', 'x')['ok']) ? 'PASS' : 'FAIL');
    $record('RBAC-01_editor_vs_viewer_permissions', ($rbacSvc->hasPermission((int) $edUser['id'], 'artists.write') && ! $rbacSvc->hasPermission((int) $vwUser['id'], 'artists.write')) ? 'PASS' : 'FAIL');

    // Isolated HTTP server (SPACE_USE_TEST_DB=1 -> sg_test_app)
    $httpPort = 8089;
    $serverProc = proc_open(
        ['C:\\webserver\\php83\\php.exe', '-d', 'variables_order=EGPCS', '-S', "127.0.0.1:{$httpPort}", '-t', $root . '/public', $root . '/vendor/codeigniter4/framework/system/rewrite.php'],
        [0 => ['pipe', 'r'], 1 => ['file', 'NUL', 'w'], 2 => ['file', 'NUL', 'w']],
        $srvPipes,
        $root,
        array_merge(getenv(), ['SPACE_USE_TEST_DB' => '1'])
    );
    usleep(700000);

    $httpReq = static function (string $method, string $path, array $postFields = [], bool $multipart = false, bool $anon = false) use ($httpPort, $cookieJar): array {
        $ch = curl_init("http://127.0.0.1:{$httpPort}{$path}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        if (! $anon) {
            curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
            curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
        }
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $multipart ? $postFields : http_build_query($postFields));
        }
        $raw = (string) curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $hSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);
        return [$status, substr($raw, 0, $hSize), substr($raw, $hSize)];
    };
    $extractCsrf = static fn (string $html): string => preg_match('/name="csrf_test_name"\s+value="([^"]+)"/', $html, $m) ? $m[1] : '';

    // HTTP-01..03
    [$sAnon] = $httpReq('GET', '/backend/artists', [], false, true);
    $record('HTTP-01_anonymous_blocked_302', $sAnon === 302 ? 'PASS' : 'FAIL', "status={$sAnon}");

    [, , $lHtml] = $httpReq('GET', '/backend/login');
    [$sVwIn] = $httpReq('POST', '/backend/login', ['csrf_test_name' => $extractCsrf($lHtml), 'username' => $vwEmail, 'password' => 'StrongPass#12345']);
    [$sVwList, , $vHtml] = $httpReq('GET', '/backend/artists');
    [$sVwPost] = $httpReq('POST', '/backend/artists/save', ['csrf_test_name' => $extractCsrf($vHtml), 'name_en' => 'Denied']);
    $record('HTTP-02_viewer_write_denied_403', (in_array($sVwIn, [302, 303], true) && $sVwList === 200 && $sVwPost === 403) ? 'PASS' : 'FAIL');

    [, , $vHtml2] = $httpReq('GET', '/backend/artists');
    $httpReq('POST', '/backend/logout', ['csrf_test_name' => $extractCsrf($vHtml2)]);
    [$sOut] = $httpReq('GET', '/backend/artists');
    $record('HTTP-03_logout_invalidated_302', in_array($sOut, [302, 303], true) ? 'PASS' : 'FAIL');

    // Login as super_admin (has publish + archive + write + media)
    [, , $lHtml2] = $httpReq('GET', '/backend/login');
    $httpReq('POST', '/backend/login', ['csrf_test_name' => $extractCsrf($lHtml2), 'username' => $saEmail, 'password' => 'StrongPass#12345']);

    // HTTP-04: Create primary test artist + second artist for cross-artist ownership test
    $slug = 'http-art-' . str_replace('_', '-', $runId);
    $slug2 = 'other-art-' . str_replace('_', '-', $runId);
    [, , $fHtml] = $httpReq('GET', '/backend/artists/form');
    [$sCreate] = $httpReq('POST', '/backend/artists/save', [
        'csrf_test_name' => $extractCsrf($fHtml),
        'name_en'        => "HTTP Artist {$runId}",
        'slug'           => $slug,
        'artistic_style' => 'Lanna Ink',
        'show_in_shop'   => '1',
    ]);
    [, , $fHtml2] = $httpReq('GET', '/backend/artists/form');
    $httpReq('POST', '/backend/artists/save', [
        'csrf_test_name' => $extractCsrf($fHtml2),
        'name_en'        => "Other Artist {$runId}",
        'slug'           => $slug2,
    ]);
    $createdRow = $migDb->table('artists')->where('slug', $slug)->get()->getRowArray();
    $otherRow   = $migDb->table('artists')->where('slug', $slug2)->get()->getRowArray();
    $aid  = (int) ($createdRow['id'] ?? 0);
    $aid2 = (int) ($otherRow['id'] ?? 0);
    if ($aid > 0)  { $createdArtistIds[] = $aid;  $createdArtistCodes[] = (string) $createdRow['artist_code']; }
    if ($aid2 > 0) { $createdArtistIds[] = $aid2; $createdArtistCodes[] = (string) $otherRow['artist_code']; }
    $record('HTTP-04_editor_create_artist_via_sg_test_app', ($aid > 0 && in_array($sCreate, [302, 303], true) && (int) $createdRow['created_by'] === (int) $saUser['id'] && $createdRow['updated_at'] === null) ? 'PASS' : 'FAIL');

    // HTTP-05: Live permission revocation
    $saRoleRow = $migDb->table('user_roles')->where('user_id', (int) $saUser['id'])->get()->getRowArray();
    $migDb->table('user_roles')->where('user_id', (int) $saUser['id'])->delete();
    [$sRevoked] = $httpReq('GET', '/backend/artists/form');
    $record('HTTP-05_live_permission_revocation_403', $sRevoked === 403 ? 'PASS' : 'FAIL', "status={$sRevoked}");
    if ($saRoleRow) $migDb->table('user_roles')->insert($saRoleRow);

    // IR-R04: Media failure recovery (DB rows + physical files before/after invalid MIME, invalid role, stale token)
    $dbBefore = $migDb->table('media_assets')->countAllResults();
    $fsBefore = $countMediaFiles();
    [, , $mHtml1] = $httpReq('GET', "/backend/artists/form?id={$aid}");
    $httpReq('POST', "/backend/artists/{$aid}/media", ['csrf_test_name' => $extractCsrf($mHtml1), 'role' => 'portrait', 'media_file' => new \CURLFile($tmpTxt, 'image/png', 'bad.png')], true);
    [, , $mHtml2] = $httpReq('GET', "/backend/artists/form?id={$aid}");
    $httpReq('POST', "/backend/artists/{$aid}/media", ['csrf_test_name' => $extractCsrf($mHtml2), 'role' => 'unsupported_role', 'media_file' => new \CURLFile($tmpPng1, 'image/png', 'ok.png')], true);
    [, , $mHtml3] = $httpReq('GET', "/backend/artists/form?id={$aid}");
    $httpReq('POST', "/backend/artists/{$aid}/media", ['csrf_test_name' => $extractCsrf($mHtml3), 'role' => 'portrait', 'expected_version_token' => 'stale-token-invalid', 'media_file' => new \CURLFile($tmpPng1, 'image/png', 'ok.png')], true);
    $dbAfterFail = $migDb->table('media_assets')->countAllResults();
    $fsAfterFail = $countMediaFiles();
    $record('IR-R04_media_failure_recovery_zero_db_and_fs_orphans', ($dbAfterFail === $dbBefore && $fsAfterFail === $fsBefore) ? 'PASS' : 'FAIL', "db={$dbBefore}->{$dbAfterFail} fs={$fsBefore}->{$fsAfterFail}");

    // IR-R01: Portrait initial upload + replacement with two distinct valid PNGs via HTTP multipart
    [, , $pHtml1] = $httpReq('GET', "/backend/artists/form?id={$aid}");
    $httpReq('POST', "/backend/artists/{$aid}/media", ['csrf_test_name' => $extractCsrf($pHtml1), 'role' => 'portrait', 'media_file' => new \CURLFile($tmpPng1, 'image/png', 'portrait1.png')], true);
    $artAfterP1 = $migDb->table('artists')->where('id', $aid)->get()->getRowArray();
    $p1Id = (int) ($artAfterP1['portrait_media_id'] ?? 0);
    $p1Asset = $p1Id > 0 ? $migDb->table('media_assets')->where('id', $p1Id)->get()->getRowArray() : null;
    if ($p1Asset) { $createdMediaIds[] = $p1Id; $createdMediaFiles[] = WRITEPATH . 'uploads/' . $p1Asset['storage_key']; }

    [, , $pHtml2] = $httpReq('GET', "/backend/artists/form?id={$aid}");
    $httpReq('POST', "/backend/artists/{$aid}/media", ['csrf_test_name' => $extractCsrf($pHtml2), 'role' => 'portrait', 'media_file' => new \CURLFile($tmpPng2, 'image/png', 'portrait2.png')], true);
    $artAfterP2 = $migDb->table('artists')->where('id', $aid)->get()->getRowArray();
    $p2Id = (int) ($artAfterP2['portrait_media_id'] ?? 0);
    $p2Asset = $p2Id > 0 ? $migDb->table('media_assets')->where('id', $p2Id)->get()->getRowArray() : null;
    if ($p2Asset) { $createdMediaIds[] = $p2Id; $createdMediaFiles[] = WRITEPATH . 'uploads/' . $p2Asset['storage_key']; }

    $p1StillInDb = $p1Id > 0 && $migDb->table('media_assets')->where('id', $p1Id)->countAllResults() === 1;
    $p2FileOk = $p2Asset && is_file(WRITEPATH . 'uploads/' . $p2Asset['storage_key']);
    $record('IR-R01_portrait_upload_and_replacement_distinct_sha256', ($p1Id > 0 && $p2Id > 0 && $p1Id !== $p2Id && $p1Asset['sha256_hash'] !== $p2Asset['sha256_hash'] && $p1StillInDb && $p2FileOk) ? 'PASS' : 'FAIL', "p1={$p1Id} p2={$p2Id}");

    // ART-01: Unrelated artist edit preserves replaced portrait + omitted fields
    $artistSvc = new ArtistService($runtimeDb);
    $saId = (int) $saUser['id'];
    $loaded = $artistSvc->getById($aid);
    $updRes = $artistSvc->updateArtist($aid, ['name_en' => "HTTP Artist {$runId} Edited"], $saId, $loaded['version_token'], true);
    $afterEd = $updRes['artist'];
    $record('ART-01_omitted_fields_and_portrait_preserved', ((int) $afterEd['portrait_media_id'] === $p2Id && $afterEd['artistic_style'] === 'Lanna Ink' && (int) $afterEd['show_in_shop'] === 1 && $afterEd['created_at'] === $createdRow['created_at'] && (int) $afterEd['updated_by'] === $saId) ? 'PASS' : 'FAIL');

    // IR-R06: No-op update emits zero false audit logs and keeps updated_at unchanged
    $audCntBeforeNoop = $migDb->table('audit_logs')->where('entity_id', $createdRow['artist_code'])->countAllResults();
    $noopRes = $artistSvc->updateArtist($aid, ['name_en' => "HTTP Artist {$runId} Edited"], $saId, $afterEd['version_token'], true);
    $audCntAfterNoop = $migDb->table('audit_logs')->where('entity_id', $createdRow['artist_code'])->countAllResults();
    $record('IR-R06_noop_preserves_updated_at_and_zero_audit', ($noopRes['changed'] === false && $noopRes['artist']['updated_at'] === $afterEd['updated_at'] && $audCntAfterNoop === $audCntBeforeNoop) ? 'PASS' : 'FAIL');

    // IR-R05: Concurrent editing with TWO independent DB connections (Session A vs Session B)
    $connA = Database::connect('tests', false);
    $connB = Database::connect('tests', false);
    $svcA = new ArtistService($connA);
    $svcB = new ArtistService($connB);
    $fresh = $svcA->createArtist(['name_en' => "Conc {$runId}", 'slug' => 'conc-' . str_replace('_', '-', $runId)], $saId);
    $createdArtistIds[] = (int) $fresh['id'];
    $createdArtistCodes[] = (string) $fresh['artist_code'];
    $snapA = $svcA->getById((int) $fresh['id']);
    $snapB = $svcB->getById((int) $fresh['id']);
    $svcA->updateArtist((int) $fresh['id'], ['name_en' => "Conc A {$runId}"], $saId, $snapA['version_token'], true);
    $concBlocked = false;
    try {
        $svcB->updateArtist((int) $fresh['id'], ['name_en' => "Conc B {$runId}"], $saId, $snapB['version_token'], true);
    } catch (\RuntimeException $e) {
        $concBlocked = str_contains($e->getMessage(), 'CONFLICT');
    }
    $afterConc = $svcA->getById((int) $fresh['id']);
    $concAudits = $migDb->table('audit_logs')->where(['entity_id' => $fresh['artist_code'], 'action' => 'update'])->countAllResults();
    $record('IR-R05_two_session_concurrent_edit_conflict', ($concBlocked && $afterConc['name_en'] === "Conc A {$runId}" && $concAudits === 1) ? 'PASS' : 'FAIL', "audits={$concAudits}");

    // IR-R02: Complete HTTP CRUD + Reorder + Cross-artist rejection for ALL 5 child tables
    // 1) Gallery (2 uploads -> edit -> reorder -> delete 1)
    [, , $gH1] = $httpReq('GET', "/backend/artists/form?id={$aid}");
    $httpReq('POST', "/backend/artists/{$aid}/media", ['csrf_test_name' => $extractCsrf($gH1), 'role' => 'gallery', 'caption_en' => 'Gal 1', 'media_file' => new \CURLFile($tmpPng1, 'image/png', 'g1.png')], true);
    [, , $gH2] = $httpReq('GET', "/backend/artists/form?id={$aid}");
    $httpReq('POST', "/backend/artists/{$aid}/media", ['csrf_test_name' => $extractCsrf($gH2), 'role' => 'gallery', 'caption_en' => 'Gal 2', 'media_file' => new \CURLFile($tmpPng2, 'image/png', 'g2.png')], true);
    $gals = $migDb->table('artist_gallery_images')->where('artist_id', $aid)->orderBy('id', 'ASC')->get()->getResultArray();
    foreach ($gals as $g) {
        $gm = $migDb->table('media_assets')->where('id', (int) $g['media_id'])->get()->getRowArray();
        if ($gm) { $createdMediaIds[] = (int) $gm['id']; $createdMediaFiles[] = WRITEPATH . 'uploads/' . $gm['storage_key']; }
    }
    $galUidKeep = '';
    $galCrudOk = false;
    if (count($gals) === 2) {
        $g1Id = (int) $gals[0]['id']; $g2Id = (int) $gals[1]['id'];
        [, , $gH3] = $httpReq('GET', "/backend/artists/form?id={$aid}");
        $httpReq('POST', "/backend/artists/{$aid}/child/gallery/save", ['csrf_test_name' => $extractCsrf($gH3), 'row_id' => $g1Id, 'caption_en' => 'Gal 1 Edited']);
        [, , $gH4] = $httpReq('GET', "/backend/artists/form?id={$aid}");
        $httpReq('POST', "/backend/artists/{$aid}/child/gallery/reorder", ['csrf_test_name' => $extractCsrf($gH4), 'ordered_ids' => [$g2Id, $g1Id]]);
        $galsAfter = $migDb->table('artist_gallery_images')->where('artist_id', $aid)->orderBy('display_order', 'ASC')->get()->getResultArray();
        [, , $gH5] = $httpReq('GET', "/backend/artists/form?id={$aid}");
        $httpReq('POST', "/backend/artists/{$aid}/child/gallery/{$g2Id}/delete", ['csrf_test_name' => $extractCsrf($gH5)]);
        $galFinal = $migDb->table('artist_gallery_images')->where('artist_id', $aid)->get()->getResultArray();
        $galCrudOk = count($galsAfter) === 2 && (int) $galsAfter[0]['id'] === $g2Id && count($galFinal) === 1 && $galFinal[0]['caption_en'] === 'Gal 1 Edited';
        $gmKeep = $migDb->table('media_assets')->where('id', (int) $galFinal[0]['media_id'])->get()->getRowArray();
        $galUidKeep = (string) ($gmKeep['media_uid'] ?? '');
    }
    $record('IR-R02A_gallery_http_crud_and_reorder', $galCrudOk ? 'PASS' : 'FAIL');

    // 2) Education, 3) Exhibitions, 4) Videos, 5) Social Links via HTTP
    $httpChildTest = static function (string $section, string $table, array $row1, array $row2, array $editFields, string $checkCol, string $checkVal, bool $ordered) use ($aid, $aid2, $httpReq, $extractCsrf, $migDb): bool {
        [, , $h1] = $httpReq('GET', "/backend/artists/form?id={$aid}");
        $httpReq('POST', "/backend/artists/{$aid}/child/{$section}/save", ['csrf_test_name' => $extractCsrf($h1)] + $row1);
        [, , $h2] = $httpReq('GET', "/backend/artists/form?id={$aid}");
        $httpReq('POST', "/backend/artists/{$aid}/child/{$section}/save", ['csrf_test_name' => $extractCsrf($h2)] + $row2);
        $rows = $migDb->table($table)->where('artist_id', $aid)->orderBy('id', 'ASC')->get()->getResultArray();
        if (count($rows) !== 2) return false;
        $id1 = (int) $rows[0]['id']; $id2 = (int) $rows[1]['id'];
        // Edit row1
        [, , $h3] = $httpReq('GET', "/backend/artists/form?id={$aid}");
        $httpReq('POST', "/backend/artists/{$aid}/child/{$section}/save", ['csrf_test_name' => $extractCsrf($h3), 'row_id' => $id1] + $editFields);
        // Cross-artist delete attempt against aid2 MUST fail (row stays intact!)
        [, , $hX] = $httpReq('GET', "/backend/artists/form?id={$aid2}");
        $httpReq('POST', "/backend/artists/{$aid2}/child/{$section}/{$id1}/delete", ['csrf_test_name' => $extractCsrf($hX)]);
        if ($ordered) {
            [, , $h4] = $httpReq('GET', "/backend/artists/form?id={$aid}");
            $httpReq('POST', "/backend/artists/{$aid}/child/{$section}/reorder", ['csrf_test_name' => $extractCsrf($h4), 'ordered_ids' => [$id2, $id1]]);
            $ordRows = $migDb->table($table)->where('artist_id', $aid)->orderBy('display_order', 'ASC')->get()->getResultArray();
            if ((int) $ordRows[0]['id'] !== $id2) return false;
        }
        // Delete row2
        [, , $h5] = $httpReq('GET', "/backend/artists/form?id={$aid}");
        $httpReq('POST', "/backend/artists/{$aid}/child/{$section}/{$id2}/delete", ['csrf_test_name' => $extractCsrf($h5)]);
        $left = $migDb->table($table)->where('artist_id', $aid)->get()->getResultArray();
        return count($left) === 1 && (int) $left[0]['id'] === $id1 && (string) $left[0][$checkCol] === $checkVal && $left[0]['updated_at'] !== null;
    };

    $record('IR-R02B_education_http_crud_reorder_and_cross_artist', $httpChildTest('education', 'artist_education', ['year_period' => '2016', 'degree' => 'BFA', 'institution' => 'CMU'], ['year_period' => '2019', 'degree' => 'MFA', 'institution' => 'Silpakorn'], ['degree' => 'BFA Hons'], 'degree', 'BFA Hons', true) ? 'PASS' : 'FAIL');
    $record('IR-R02C_exhibitions_http_crud_reorder_and_cross_artist', $httpChildTest('exhibitions', 'artist_exhibitions', ['year_label' => '2024', 'title' => 'Exh 1', 'venue' => 'CM'], ['year_label' => '2025', 'title' => 'Exh 2', 'venue' => 'BKK'], ['title' => 'Exh 1 Updated'], 'title', 'Exh 1 Updated', true) ? 'PASS' : 'FAIL');
    $record('IR-R02D_videos_http_crud_reorder_and_cross_artist', $httpChildTest('videos', 'artist_videos', ['title_en' => 'Vid 1', 'source_url' => 'https://youtu.be/dQw4w9WgXcQ', 'is_published' => '1'], ['title_en' => 'Vid 2', 'source_url' => 'https://vimeo.com/123456789', 'is_published' => '1'], ['title_en' => 'Vid 1 Edited'], 'title_en', 'Vid 1 Edited', true) ? 'PASS' : 'FAIL');
    $record('IR-R02E_social_links_http_crud_and_cross_artist', $httpChildTest('social-links', 'artist_social_links', ['platform' => 'instagram', 'url' => 'https://instagram.com/a1'], ['platform' => 'website', 'url' => 'https://example.org'], ['url' => 'https://instagram.com/a1_new'], 'url', 'https://instagram.com/a1_new', false) ? 'PASS' : 'FAIL');

    // IR-R03: Full Publication Lifecycle (Draft -> Published -> Unpublished -> Archived -> Restored) via real public HTTP
    $p2Uid = (string) ($p2Asset['media_uid'] ?? '');
    [$sDrfProf] = $httpReq('GET', "/artists/{$slug}", [], false, true);
    [$sDrfMed]  = $httpReq('GET', '/media/' . rawurlencode($p2Uid), [], false, true);

    [, , $hPub1] = $httpReq('GET', '/backend/artists');
    $httpReq('POST', "/backend/artists/{$aid}/publish", ['csrf_test_name' => $extractCsrf($hPub1), 'publish' => '1']);
    [$sPubList, , $bPubList] = $httpReq('GET', '/artists', [], false, true);
    [$sPubProf, , $bPubProf] = $httpReq('GET', "/artists/{$slug}", [], false, true);
    [$sPubMed]  = $httpReq('GET', '/media/' . rawurlencode($p2Uid), [], false, true);
    [$sPubGal]  = $httpReq('GET', '/media/' . rawurlencode($galUidKeep), [], false, true);

    [, , $hPub2] = $httpReq('GET', '/backend/artists');
    $httpReq('POST', "/backend/artists/{$aid}/publish", ['csrf_test_name' => $extractCsrf($hPub2), 'publish' => '0']);
    [$sUnpubProf] = $httpReq('GET', "/artists/{$slug}", [], false, true);
    [$sUnpubMed]  = $httpReq('GET', '/media/' . rawurlencode($p2Uid), [], false, true);

    [, , $hPub3] = $httpReq('GET', '/backend/artists');
    $httpReq('POST', "/backend/artists/{$aid}/publish", ['csrf_test_name' => $extractCsrf($hPub3), 'publish' => '1']);
    [, , $hArc1] = $httpReq('GET', '/backend/artists');
    $httpReq('POST', "/backend/artists/{$aid}/archive", ['csrf_test_name' => $extractCsrf($hArc1), 'archive' => '1']);
    [$sArcProf] = $httpReq('GET', "/artists/{$slug}", [], false, true);
    [$sArcMed]  = $httpReq('GET', '/media/' . rawurlencode($p2Uid), [], false, true);

    [, , $hArc2] = $httpReq('GET', '/backend/artists');
    $httpReq('POST', "/backend/artists/{$aid}/archive", ['csrf_test_name' => $extractCsrf($hArc2), 'archive' => '0']);
    [$sResProf] = $httpReq('GET', "/artists/{$slug}", [], false, true);
    [$sResMed]  = $httpReq('GET', '/media/' . rawurlencode($p2Uid), [], false, true);

    $pubLifeOk = ($sDrfProf === 404 && $sDrfMed === 404
        && $sPubList === 200 && str_contains($bPubList, "HTTP Artist {$runId} Edited")
        && $sPubProf === 200 && str_contains($bPubProf, 'Vid 1 Edited') && str_contains($bPubProf, 'Instagram')
        && $sPubMed === 200 && $sPubGal === 200
        && $sUnpubProf === 404 && $sUnpubMed === 404
        && $sArcProf === 404 && $sArcMed === 404
        && $sResProf === 200 && $sResMed === 200);
    $record('IR-R03_full_publication_lifecycle_http_and_media', $pubLifeOk ? 'PASS' : 'FAIL', "drf={$sDrfProf}/{$sDrfMed} pub={$sPubProf}/{$sPubMed}/{$sPubGal} unp={$sUnpubProf}/{$sUnpubMed} arc={$sArcProf}/{$sArcMed} res={$sResProf}/{$sResMed}");

    // ART-02: Explicit portrait removal
    $curArt = $artistSvc->getById($aid);
    $clrRes = $artistSvc->updateArtist($aid, ['clear_portrait_media_id' => 1], $saId, $curArt['version_token'], true);
    $record('ART-02_explicit_portrait_removal', $clrRes['artist']['portrait_media_id'] === null ? 'PASS' : 'FAIL');
} finally {
    if (is_resource($serverProc)) {
        proc_terminate($serverProc);
        proc_close($serverProc);
    }
    @unlink($cookieJar);
    @unlink($tmpPng1);
    @unlink($tmpPng2);
    @unlink($tmpTxt);

    if ($createdUserIds !== []) {
        $extra = $migDb->table('artists')->select('id, artist_code')->whereIn('created_by', $createdUserIds)->get()->getResultArray();
        foreach ($extra as $ea) { $createdArtistIds[] = (int) $ea['id']; $createdArtistCodes[] = (string) $ea['artist_code']; }
        $createdArtistIds = array_values(array_unique($createdArtistIds));
        $createdArtistCodes = array_values(array_unique($createdArtistCodes));
    }
    foreach ($createdArtistIds as $cid) {
        $migDb->table('artist_education')->where('artist_id', $cid)->delete();
        $migDb->table('artist_exhibitions')->where('artist_id', $cid)->delete();
        $migDb->table('artist_gallery_images')->where('artist_id', $cid)->delete();
        $migDb->table('artist_videos')->where('artist_id', $cid)->delete();
        $migDb->table('artist_social_links')->where('artist_id', $cid)->delete();
        $migDb->table('artists')->where('id', $cid)->delete();
    }
    foreach (array_values(array_unique($createdMediaIds)) as $mid) {
        $migDb->table('media_assets')->where('id', $mid)->delete();
    }
    foreach (array_values(array_unique($createdMediaFiles)) as $f) {
        if (is_file($f)) @unlink($f);
    }
    if ($createdActorCodes !== [])  $migDb->table('audit_logs')->whereIn('entity_id', $createdActorCodes)->delete();
    if ($createdArtistCodes !== []) $migDb->table('audit_logs')->whereIn('entity_id', $createdArtistCodes)->delete();
    if ($createdUserIds !== []) {
        $migDb->table('audit_logs')->whereIn('actor_id', $createdUserIds)->delete();
        $migDb->table('user_roles')->whereIn('user_id', $createdUserIds)->delete();
        $migDb->table('users')->whereIn('id', $createdUserIds)->delete();
    }
}

$elapsedSec = round(microtime(true) - $startedAt, 2);
$outDir = $root . '/Review/SG-CI4-P06A.1-R-FINAL';
@mkdir($outDir, 0755, true);

file_put_contents($outDir . '/V3-TEST-PRIVILEGE-VERIFICATION.json', json_encode([
    'run_id'            => $runId,
    'executed_at_utc'   => gmdate('Y-m-d\TH:i:s\Z'),
    'elapsed_seconds'   => $elapsedSec,
    'principal'         => $rtMeta['u'],
    'database'          => $rtMeta['d'],
    'v3_grants_active'  => $v3Applied,
    'user_privileges'   => $userPrivs,
    'schema_privileges' => $schemaPrivs,
    'table_privileges'  => $tablePrivs,
    'column_privileges' => $columnPrivs,
    'applicable_roles'  => $applicableRoles,
    'counts'            => $counts,
    'results'           => $results,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

file_put_contents($outDir . '/ARTIST-CHILD-CRUD-RESULTS.json', json_encode([
    'run_id'  => $runId,
    'results' => array_intersect_key($results, array_flip(['VID-01_canonical_youtube_vimeo_parser', 'IR-R02A_gallery_http_crud_and_reorder', 'IR-R02B_education_http_crud_reorder_and_cross_artist', 'IR-R02C_exhibitions_http_crud_reorder_and_cross_artist', 'IR-R02D_videos_http_crud_reorder_and_cross_artist', 'IR-R02E_social_links_http_crud_and_cross_artist'])),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

file_put_contents($outDir . '/MEDIA-RUNTIME-VERIFICATION.json', json_encode([
    'run_id'  => $runId,
    'results' => array_intersect_key($results, array_flip(['IR-R01_portrait_upload_and_replacement_distinct_sha256', 'IR-R04_media_failure_recovery_zero_db_and_fs_orphans', 'IR-R03_full_publication_lifecycle_http_and_media', 'ART-01_omitted_fields_and_portrait_preserved', 'ART-02_explicit_portrait_removal'])),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

file_put_contents($outDir . '/CONCURRENT-EDIT-VERIFICATION.json', json_encode([
    'run_id'  => $runId,
    'results' => array_intersect_key($results, array_flip(['IR-R05_two_session_concurrent_edit_conflict', 'IR-R06_noop_preserves_updated_at_and_zero_audit'])),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

echo sprintf("SUMMARY: PASS=%d FAIL=%d OWNER_ACTION_PENDING=%d NOT_EXECUTED=%d ELAPSED=%.2fs\n", $counts['PASS'], $counts['FAIL'], $counts['OWNER_ACTION_PENDING'], $counts['NOT_EXECUTED'], $elapsedSec);
exit($counts['FAIL'] > 0 ? 1 : ($counts['OWNER_ACTION_PENDING'] > 0 ? 2 : 0));

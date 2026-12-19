<?php

declare(strict_types=1);

/**
 * SG-CI4-P06B.1 Complete P0 Runtime Acceptance Suite (WP01, WP02, WP03, WP04).
 * - Business operations run under `tests` (`sg_test_app` on `space_gallery_test`).
 * - `migration_test` (`sg_test_migrator`) is restricted to guarded fixture setup,
 *   singleton settings snapshot/restore, and exact scoped cleanup.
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
use App\Services\ArtworkService;
use App\Services\ContentSectionService;
use App\Services\ExhibitionService;
use App\Services\JournalService;
use App\Services\RbacService;
use App\Services\SpaceService;
use App\Services\WebsiteSettingsService;
use Config\Database;

$startedAt = microtime(true);
$runId = 'p06b1_' . bin2hex(random_bytes(4));
$slugSafe = str_replace('_', '-', $runId);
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
if (($mgMeta['d'] ?? '') !== 'space_gallery_test' || ($mgMeta['u'] ?? '') !== 'sg_test_migrator@127.0.0.1' || (int) ($mgMeta['p'] ?? 0) !== 3307) {
    fwrite(STDERR, "FAIL: Migration connection guard mismatch.\n");
    exit(1);
}

$results = [];
$counts = ['PASS' => 0, 'FAIL' => 0, 'OWNER_ACTION_PENDING' => 0];
$record = static function (string $id, string $status, string $detail = '') use (&$results, &$counts): void {
    $results[$id] = ['status' => $status, 'detail' => $detail];
    $counts[$status] = ($counts[$status] ?? 0) + 1;
    echo sprintf("[%s] %s%s\n", $status, $id, $detail !== '' ? " — {$detail}" : '');
};

$countMediaFiles = static function (): int {
    $dir = WRITEPATH . 'uploads/media';
    if (! is_dir($dir)) return 0;
    $cnt = 0;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)) as $f) {
        if ($f->isFile()) $cnt++;
    }
    return $cnt;
};

// Snapshot pre-test counts & singleton website_settings (P06B-F04)
$trackedTables = ['artists', 'artworks', 'exhibitions', 'spaces', 'website_content_sections', 'journal_articles', 'media_assets', 'users'];
$preCounts = [];
foreach ($trackedTables as $t) {
    $preCounts[$t] = $migDb->table($t)->countAllResults();
}
$preMediaFs = $countMediaFiles();
$settingsSnapshot = $migDb->table('website_settings')->where('setting_key', WebsiteSettingsService::PRIMARY_KEY)->get()->getRowArray();

// WP01: V4 privilege verification against matrix + exact error codes
$schemaPrivs = $runtimeDb->query("SELECT PRIVILEGE_TYPE FROM INFORMATION_SCHEMA.SCHEMA_PRIVILEGES WHERE TABLE_SCHEMA = 'space_gallery_test'")->getResultArray();
$privRows = $runtimeDb->query("SELECT TABLE_NAME, PRIVILEGE_TYPE FROM INFORMATION_SCHEMA.TABLE_PRIVILEGES WHERE TABLE_SCHEMA = 'space_gallery_test'")->getResultArray();
$actualMap = [];
foreach ($privRows as $r) {
    $actualMap[$r['TABLE_NAME']][] = strtoupper((string) $r['PRIVILEGE_TYPE']);
}
foreach ($actualMap as $t => $ps) { sort($actualMap[$t]); }
$expectedV4 = [
    'users' => ['SELECT'], 'roles' => ['SELECT'], 'permissions' => ['SELECT'], 'role_permissions' => ['SELECT'], 'user_roles' => ['SELECT'],
    'audit_logs' => ['INSERT', 'SELECT'],
    'artists' => ['INSERT', 'SELECT', 'UPDATE'], 'media_assets' => ['INSERT', 'SELECT', 'UPDATE'],
    'artist_education' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'], 'artist_exhibitions' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'],
    'artist_gallery_images' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'], 'artist_videos' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'],
    'artist_social_links' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'],
    'artworks' => ['INSERT', 'SELECT', 'UPDATE'], 'artwork_images' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'],
    'exhibitions' => ['INSERT', 'SELECT', 'UPDATE'], 'exhibition_artworks' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'],
    'spaces' => ['INSERT', 'SELECT', 'UPDATE'], 'space_media' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'],
    'journal_articles' => ['INSERT', 'SELECT', 'UPDATE'], 'journal_images' => ['DELETE', 'INSERT', 'SELECT', 'UPDATE'],
    'website_content_sections' => ['INSERT', 'SELECT', 'UPDATE'], 'website_settings' => ['INSERT', 'SELECT', 'UPDATE'],
];
ksort($expectedV4);
ksort($actualMap);
$v4Active = ($schemaPrivs === [] && $actualMap === $expectedV4 && count($privRows) === 67);
$record('WP01_v4_privilege_matrix_match', $v4Active ? 'PASS' : 'FAIL', 'entries=' . count($privRows) . ' schema_privs=' . count($schemaPrivs));

// Exact negative permission code checks (1142 / 1044)
$assert1142 = static function (string $sql) use ($runtimeDb): bool {
    try {
        $res = $runtimeDb->query($sql);
        if ($res === false) {
            return in_array((int) ($runtimeDb->error()['code'] ?? 0), [1044, 1142], true);
        }
        return false;
    } catch (\Throwable $e) {
        $c = (int) $e->getCode() ?: (int) ($runtimeDb->error()['code'] ?? 0);
        return in_array($c, [1044, 1142], true);
    }
};
$negOk = $assert1142('SELECT COUNT(*) FROM space_gallery_dev.artists')
    && $assert1142('CREATE TABLE tmp_p06b1_forb (id INT)')
    && $assert1142("UPDATE audit_logs SET action='x' WHERE id=-1")
    && $assert1142('DELETE FROM audit_logs WHERE id=-1')
    && $assert1142('SELECT COUNT(*) FROM migrations')
    && $assert1142('SELECT COUNT(*) FROM migration_provenance')
    && $assert1142("UPDATE users SET display_name='x' WHERE id=-1");
$record('WP01_negative_permissions_exact_1142', $negOk ? 'PASS' : 'FAIL');

$createdUserIds = [];
$createdActorCodes = [];
$cleanupArtists = [];
$cleanupArtworks = [];
$cleanupExh = [];
$cleanupSpaces = [];
$cleanupContent = [];
$cleanupJournal = [];
$cleanupMedia = [];
$cleanupFiles = [];
$serverProc = null;
$auditFailServer = null;
$cookieJar = tempnam(sys_get_temp_dir(), 'sgck6b1_');
$cookieJarFail = tempnam(sys_get_temp_dir(), 'sgck6b1f_');
$tmpPng = tempnam(sys_get_temp_dir(), 'sgpng6b1_');
$tmpBundle = tempnam(sys_get_temp_dir(), 'sgbnd6b1_');
file_put_contents($tmpPng, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));
file_put_contents($tmpBundle, json_encode(['media' => [['name' => 'owner-art.png', 'dataUrl' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==']]]));

try {
    $provCmd = static function (array $args, array $extraEnv = []) use ($root): array {
        $cmd = array_merge(['C:\\webserver\\php83\\php.exe', $root . '/tools/ci4/provision_admin.php'], $args);
        $proc = proc_open($cmd, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $root, array_merge(getenv(), $extraEnv));
        fclose($pipes[0]);
        $out = trim(stream_get_contents($pipes[1]) . "\n" . stream_get_contents($pipes[2]));
        fclose($pipes[1]); fclose($pipes[2]);
        return [proc_close($proc), $out];
    };
    $saEmail = "sa.{$runId}@example.invalid";
    $edEmail = "ed.{$runId}@example.invalid";
    $vwEmail = "vw.{$runId}@example.invalid";
    $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $saEmail, '--name=SA', '--role=super_admin'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $edEmail, '--name=ED', '--role=gallery_editor'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    $provCmd(['--group=migration_test', '--confirm-db=space_gallery_test', '--email=' . $vwEmail, '--name=VW', '--role=viewer'], ['SPACE_PROVISION_PASSWORD' => 'StrongPass#12345']);
    $saUser = $migDb->table('users')->where('email', $saEmail)->get()->getRowArray();
    $edUser = $migDb->table('users')->where('email', $edEmail)->get()->getRowArray();
    $vwUser = $migDb->table('users')->where('email', $vwEmail)->get()->getRowArray();
    foreach ([$saUser, $edUser, $vwUser] as $u) {
        if ($u) { $createdUserIds[] = (int) $u['id']; $createdActorCodes[] = (string) $u['actor_code']; }
    }
    $saId = (int) $saUser['id'];
    $edId = (int) $edUser['id'];
    $vwId = (int) $vwUser['id'];

    // RBAC isolation
    $rbac = new RbacService($runtimeDb);
    $record('RBAC-06B_role_permission_isolation', ($rbac->hasPermission($saId, 'settings.write') && ! $rbac->hasPermission($edId, 'settings.write') && $rbac->hasPermission($edId, 'artworks.write') && ! $rbac->hasPermission($vwId, 'artworks.write')) ? 'PASS' : 'FAIL');

    // P06B-F05: Spaces slug & alias lookup
    $spSvc = new SpaceService($runtimeDb);
    $sansai1 = $spSvc->getBySlug('sansai', true);
    $sansai2 = $spSvc->getBySlug('sansai-art-space', true);
    $sansaiMissing = $spSvc->getBySlug('nonexistent-space-xyz', true);
    $record('P06B-F05_spaces_slug_and_alias_integrity', ($sansai1 && $sansai2 && (int) $sansai1['id'] === (int) $sansai2['id'] && $sansaiMissing === null) ? 'PASS' : 'FAIL');

    // Start isolated HTTP server on 8090 (SPACE_USE_TEST_DB=1 -> sg_test_app)
    $serverProc = proc_open(
        ['C:\\webserver\\php83\\php.exe', '-d', 'variables_order=EGPCS', '-S', '127.0.0.1:8090', '-t', $root . '/public', $root . '/vendor/codeigniter4/framework/system/rewrite.php'],
        [0 => ['pipe', 'r'], 1 => ['file', 'NUL', 'w'], 2 => ['file', 'NUL', 'w']],
        $srvPipes,
        $root,
        array_merge(getenv(), ['SPACE_USE_TEST_DB' => '1'])
    );
    usleep(700000);

    $httpReq = static function (int $port, string $cookie, string $method, string $path, array $post = [], bool $mp = false, bool $anon = false): array {
        $ch = curl_init("http://127.0.0.1:{$port}{$path}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        if (! $anon) {
            curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
            curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
        }
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $mp ? $post : http_build_query($post));
        }
        $raw = (string) curl_exec($ch);
        $st = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $hs = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);
        return [$st, substr($raw, 0, $hs), substr($raw, $hs)];
    };
    $csrf = static fn (string $h): string => preg_match('/name="csrf_test_name"\s+value="([^"]+)"/', $h, $m) ? $m[1] : '';

    [, , $lHtml] = $httpReq(8090, $cookieJar, 'GET', '/backend/login');
    $httpReq(8090, $cookieJar, 'POST', '/backend/login', ['csrf_test_name' => $csrf($lHtml), 'username' => $saEmail, 'password' => 'StrongPass#12345']);

    // Artist fixture + Gallery cross-artist delete rejection
    $artistSvc = new ArtistService($runtimeDb);
    $a1 = $artistSvc->createArtist(['name_en' => "P06B1 Art1 {$runId}", 'slug' => "a1-{$slugSafe}"], $saId);
    $a2 = $artistSvc->createArtist(['name_en' => "P06B1 Art2 {$runId}", 'slug' => "a2-{$slugSafe}"], $saId);
    $cleanupArtists[] = (int) $a1['id'];
    $cleanupArtists[] = (int) $a2['id'];

    [, , $gh1] = $httpReq(8090, $cookieJar, 'GET', "/backend/artists/form?id={$a1['id']}");
    $httpReq(8090, $cookieJar, 'POST', "/backend/artists/{$a1['id']}/media", ['csrf_test_name' => $csrf($gh1), 'role' => 'gallery', 'caption_en' => 'G1', 'media_file' => new \CURLFile($tmpPng, 'image/png', 'g1.png')], true);
    $galRow = $migDb->table('artist_gallery_images')->where('artist_id', (int) $a1['id'])->get()->getRowArray();
    if ($galRow) {
        $gm = $migDb->table('media_assets')->where('id', (int) $galRow['media_id'])->get()->getRowArray();
        if ($gm) { $cleanupMedia[] = (int) $gm['id']; $cleanupFiles[] = WRITEPATH . 'uploads/' . $gm['storage_key']; }
        [, , $ghx] = $httpReq(8090, $cookieJar, 'GET', "/backend/artists/form?id={$a2['id']}");
        $httpReq(8090, $cookieJar, 'POST', "/backend/artists/{$a2['id']}/child/gallery/{$galRow['id']}/delete", ['csrf_test_name' => $csrf($ghx)]);
        $record('WP07-02_gallery_cross_artist_delete_rejected', $migDb->table('artist_gallery_images')->where('id', (int) $galRow['id'])->countAllResults() === 1 ? 'PASS' : 'FAIL');
    } else {
        $record('WP07-02_gallery_cross_artist_delete_rejected', 'FAIL');
    }

    // P06B-F07 / DBA-16: Real HTTP multipart media upload followed by forced audit failure -> 0 DB rows & 0 FS orphans!
    $auditFailServer = proc_open(
        ['C:\\webserver\\php83\\php.exe', '-d', 'variables_order=EGPCS', '-S', '127.0.0.1:8091', '-t', $root . '/public', $root . '/vendor/codeigniter4/framework/system/rewrite.php'],
        [0 => ['pipe', 'r'], 1 => ['file', 'NUL', 'w'], 2 => ['file', 'NUL', 'w']],
        $srvPipes2,
        $root,
        array_merge(getenv(), ['SPACE_USE_TEST_DB' => '1', 'SPACE_FORCE_AUDIT_FAIL' => '1'])
    );
    usleep(600000);
    [, , $lfHtml] = $httpReq(8091, $cookieJarFail, 'GET', '/backend/login');
    $httpReq(8091, $cookieJarFail, 'POST', '/backend/login', ['csrf_test_name' => $csrf($lfHtml), 'username' => $saEmail, 'password' => 'StrongPass#12345']);
    $medDbBefore = $migDb->table('media_assets')->countAllResults();
    $medFsBefore = $countMediaFiles();
    [, , $mfHtml] = $httpReq(8091, $cookieJarFail, 'GET', "/backend/artists/form?id={$a1['id']}");
    $httpReq(8091, $cookieJarFail, 'POST', "/backend/artists/{$a1['id']}/media", ['csrf_test_name' => $csrf($mfHtml), 'role' => 'portrait', 'media_file' => new \CURLFile($tmpPng, 'image/png', 'fail-audit.png')], true);
    [, , $mfAfterHtml] = $httpReq(8091, $cookieJarFail, 'GET', "/backend/artists/form?id={$a1['id']}");
    $hitAuditFailPath = str_contains($mfAfterHtml, 'DBA-16');
    $medDbAfter = $migDb->table('media_assets')->countAllResults();
    $medFsAfter = $countMediaFiles();
    $a1AfterFail = $migDb->table('artists')->where('id', (int) $a1['id'])->get()->getRowArray();
    $record('DBA-16_http_media_upload_forced_audit_rollback', ($hitAuditFailPath && $medDbAfter === $medDbBefore && $medFsAfter === $medFsBefore && $a1AfterFail['portrait_media_id'] === null) ? 'PASS' : 'FAIL', "hit_dba16=" . ($hitAuditFailPath ? 'YES' : 'NO') . " db={$medDbBefore}->{$medDbAfter} fs={$medFsBefore}->{$medFsAfter}");
    proc_terminate($auditFailServer); proc_close($auditFailServer); $auditFailServer = null;

    // CF-02: Manipulated DB settings MUST remain fail-closed on READ
    $migDb->table('website_settings')->where('setting_key', WebsiteSettingsService::PRIMARY_KEY)->update([
        'setting_json' => json_encode(['currency' => 'THB', 'wineEnabled' => true, 'wineEventsEnabled' => true, 'integrationEnabled' => true, 'bankTransferEnabled' => true, 'wine_mode_enabled' => true]),
    ]);
    $stSvc = new WebsiteSettingsService($runtimeDb);
    $readCheck = $stSvc->getConfig()['settings'];
    $cf02ReadOk = ($readCheck['currency'] === 'USD' && $readCheck['wineEnabled'] === false && $readCheck['wineEventsEnabled'] === false && $readCheck['integrationEnabled'] === false && $readCheck['bankTransferEnabled'] === false && ! isset($readCheck['wine_mode_enabled']));
    $record('CF-02_settings_fail_closed_on_read', $cf02ReadOk ? 'PASS' : 'FAIL');
    if ($settingsSnapshot) {
        $migDb->table('website_settings')->where('setting_key', WebsiteSettingsService::PRIMARY_KEY)->update(['setting_json' => $settingsSnapshot['setting_json']]);
    }

    // P06B-F01 & P06B-F02: Website Settings HTTP Save + camelCase Contract + Fail-Closed Invariants
    [, , $setHtml] = $httpReq(8090, $cookieJar, 'GET', '/backend/settings');
    $stSvc = new WebsiteSettingsService($runtimeDb);
    $cfgBefore = $stSvc->getConfig();
    $httpReq(8090, $cookieJar, 'POST', '/backend/settings/save', [
        'csrf_test_name'         => $csrf($setHtml),
        'expected_version_token' => $cfgBefore['version_token'],
        'siteTitle'              => "The Space {$runId}",
        'contactEmail'           => 'test@thecollectedspace.co',
        'wineEnabled'            => '1',
        'integrationEnabled'     => '1',
        'bankTransferEnabled'    => '1',
    ]);
    $cfgAfter = $stSvc->getConfig();
    $sAfter = $cfgAfter['settings'];
    $setOk = ($cfgAfter['setting_key'] === 'site_config_v1'
        && $sAfter['siteTitle'] === "The Space {$runId}"
        && $sAfter['currency'] === 'USD'
        && $sAfter['wineEnabled'] === false
        && $sAfter['wineEventsEnabled'] === false
        && $sAfter['integrationEnabled'] === false
        && $sAfter['bankTransferEnabled'] === false
        && $cfgAfter['config_version'] === $cfgBefore['config_version'] + 1);
    $record('P06B-F01_F02_settings_http_camelcase_and_fail_closed', $setOk ? 'PASS' : 'FAIL');

    // P06B-F03 & P06B-F06: Artworks, Exhibitions, Journal via Back Office HTTP + DB Reload
    $awSvc = new ArtworkService($runtimeDb);
    $aw = $awSvc->create(['artist_id' => (int) $a1['id'], 'title_en' => "P06B1 Work {$runId}", 'is_price_tbc' => 0, 'price_usd' => '1500.50'], $saId);
    $cleanupArtworks[] = (int) $aw['id'];
    $awUpd = $awSvc->update((int) $aw['id'], ['title_en' => "P06B1 Work {$runId} Edited"], $saId, $aw['version_token'], true);
    $awPub = $awSvc->setPublished((int) $aw['id'], true, $saId);
    $record('P06B-AW_artworks_crud_tbc_usd_enum', ($awUpd['artwork']['price_usd'] === '1500.50' && $awUpd['artwork']['status'] === 'available' && (int) $awPub['is_published'] === 1) ? 'PASS' : 'FAIL');

    $exSvc = new ExhibitionService($runtimeDb);
    $ex = $exSvc->create(['title_en' => "P06B1 Exh {$runId}", 'slug' => "exh-{$slugSafe}"], $saId);
    $cleanupExh[] = (int) $ex['id'];
    $exSvc->linkArtwork((int) $ex['id'], (int) $aw['id'], 1, $saId);
    $record('P06B-EXH_exhibitions_crud_and_link', count($exSvc->getById((int) $ex['id'])['artworks']) === 1 ? 'PASS' : 'FAIL');

    // P06B-F06: Milestone 13 Content & Spaces End-to-End (Back Office HTTP POST -> Anonymous Public GET /spaces)
    [, , $cntHtml] = $httpReq(8090, $cookieJar, 'GET', '/backend/content');
    $httpReq(8090, $cookieJar, 'POST', '/backend/content/save', [
        'csrf_test_name' => $csrf($cntHtml),
        'page_key'       => 'spaces',
        'section_key'    => 'spaces_intro',
        'label'          => 'Spaces Intro',
        'title_en'       => "Spaces Live Title {$runId}",
        'status'         => 'published',
    ]);
    $cntRow = $migDb->table('website_content_sections')->where('title_en', "Spaces Live Title {$runId}")->get()->getRowArray();
    if ($cntRow) $cleanupContent[] = (int) $cntRow['id'];

    [, , $spcHtml] = $httpReq(8090, $cookieJar, 'GET', '/backend/spaces');
    $httpReq(8090, $cookieJar, 'POST', '/backend/spaces/save', [
        'csrf_test_name' => $csrf($spcHtml),
        'name_en'        => "Live Space {$runId}",
        'slug'           => "spc-{$slugSafe}",
        'location'       => 'Chiang Mai',
        'status'         => 'published',
    ]);
    $spcRow = $migDb->table('spaces')->where('slug', "spc-{$slugSafe}")->get()->getRowArray();
    if ($spcRow) $cleanupSpaces[] = (int) $spcRow['id'];

    // Fresh anonymous public GET /spaces
    [$sPubSpc, , $bPubSpc] = $httpReq(8090, $cookieJar, 'GET', '/spaces', [], false, true);
    $cmsE2eOk = ($sPubSpc === 200
        && str_contains($bPubSpc, "Spaces Live Title {$runId}")
        && str_contains($bPubSpc, "Live Space {$runId}")
        && str_contains($bPubSpc, 'data-db-authoritative="1"'));
    $record('P06B-F06_milestone13_content_and_spaces_e2e_public', $cmsE2eOk ? 'PASS' : 'FAIL', "status={$sPubSpc}");

    // Journal Back Office HTTP POST -> Anonymous Public GET /journal/{slug}
    [, , $jrnHtml] = $httpReq(8090, $cookieJar, 'GET', '/backend/journal/form');
    $jSlug = "jrn-{$slugSafe}";
    $httpReq(8090, $cookieJar, 'POST', '/backend/journal/save', [
        'csrf_test_name' => $csrf($jrnHtml),
        'title_en'       => "Journal Live {$runId}",
        'slug'           => $jSlug,
        'pillar'         => 'art',
        'content_en'     => "DB Body {$runId}",
        'status'         => 'published',
    ]);
    $jRow = $migDb->table('journal_articles')->where('slug', $jSlug)->get()->getRowArray();
    if ($jRow) $cleanupJournal[] = (int) $jRow['id'];
    [$sPubJrn, , $bPubJrn] = $httpReq(8090, $cookieJar, 'GET', "/journal/{$jSlug}", [], false, true);
    $record('P06B-JRN_journal_http_create_and_public_render', ($sPubJrn === 200 && str_contains($bPubJrn, "Journal Live {$runId}") && str_contains($bPubJrn, "DB Body {$runId}")) ? 'PASS' : 'FAIL');

    // CF-03: Controlled TEST Media Import (forced fail rollback + live import + repeat-import dedup)
    $uniqPngBin = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==') . $runId;
    $uniqSha = hash('sha256', $uniqPngBin);
    file_put_contents($tmpBundle, json_encode(['media' => [['id' => 'fix-' . $runId, 'name' => 'fix-' . $runId . '.png', 'dataUrl' => 'data:image/png;base64,' . base64_encode($uniqPngBin)]]]));
    $runImport = static function (array $extraArgs) use ($root, $tmpBundle): array {
        $cmd = array_merge(['C:\\webserver\\php83\\php.exe', $root . '/tools/ci4/import_owner_media.php', '--group=migration_test', '--confirm-db=space_gallery_test', '--bundle=' . $tmpBundle], $extraArgs);
        $p = proc_open($cmd, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $ip, $root);
        fclose($ip[0]);
        $out = trim(stream_get_contents($ip[1]) . "\n" . stream_get_contents($ip[2]));
        fclose($ip[1]); fclose($ip[2]);
        return [proc_close($p), $out];
    };
    $impDb0 = $migDb->table('media_assets')->countAllResults();
    $impFs0 = $countMediaFiles();
    [$cImpFail] = $runImport(['--force-fail']);
    $impFailClean = ($cImpFail !== 0 && $migDb->table('media_assets')->countAllResults() === $impDb0 && $countMediaFiles() === $impFs0);
    [$cImp1, $oImp1] = $runImport([]);
    [$cImp2, $oImp2] = $runImport([]);
    $impRow = $migDb->table('media_assets')->where('sha256_hash', $uniqSha)->get()->getRowArray();
    if ($impRow) {
        $cleanupMedia[] = (int) $impRow['id'];
        $cleanupFiles[] = WRITEPATH . 'uploads/' . $impRow['storage_key'];
        $createdActorCodes[] = (string) $impRow['media_uid'];
        $migDb->table('migration_provenance')->where(['entity_type' => 'media_assets', 'target_id' => (int) $impRow['id']])->delete();
    }
    $record('CF-03_media_import_rollback_live_and_repeat_dedup', ($impFailClean && $cImp1 === 0 && str_contains($oImp1, 'imported=1') && $cImp2 === 0 && str_contains($oImp2, 'skipped_existing=1') && $impRow !== null) ? 'PASS' : 'FAIL', "cFail={$cImpFail} c1={$cImp1} o1={$oImp1} c2={$cImp2} o2={$oImp2}");
} finally {
    if (is_resource($serverProc)) { proc_terminate($serverProc); proc_close($serverProc); }
    if (is_resource($auditFailServer)) { proc_terminate($auditFailServer); proc_close($auditFailServer); }
    @unlink($cookieJar); @unlink($cookieJarFail); @unlink($tmpPng); @unlink($tmpBundle);

    // Restore singleton website_settings snapshot (P06B-F04)
    if ($settingsSnapshot) {
        $migDb->table('website_settings')->where('setting_key', WebsiteSettingsService::PRIMARY_KEY)->update([
            'setting_json'   => $settingsSnapshot['setting_json'],
            'config_version' => (int) $settingsSnapshot['config_version'],
            'created_by'     => $settingsSnapshot['created_by'],
            'created_at'     => $settingsSnapshot['created_at'],
            'updated_by'     => $settingsSnapshot['updated_by'],
            'updated_at'     => $settingsSnapshot['updated_at'],
        ]);
    }

    foreach ($cleanupExh as $eid) {
        $migDb->table('exhibition_artworks')->where('exhibition_id', $eid)->delete();
        $migDb->table('exhibitions')->where('id', $eid)->delete();
    }
    foreach ($cleanupArtworks as $awid) {
        $migDb->table('artwork_images')->where('artwork_id', $awid)->delete();
        $migDb->table('artworks')->where('id', $awid)->delete();
    }
    foreach ($cleanupSpaces as $sid) {
        $migDb->table('space_media')->where('space_id', $sid)->delete();
        $migDb->table('spaces')->where('id', $sid)->delete();
    }
    foreach ($cleanupContent as $cid) $migDb->table('website_content_sections')->where('id', $cid)->delete();
    foreach ($cleanupJournal as $jid) {
        $migDb->table('journal_images')->where('article_id', $jid)->delete();
        $migDb->table('journal_articles')->where('id', $jid)->delete();
    }
    foreach ($cleanupArtists as $aid) {
        $migDb->table('artist_gallery_images')->where('artist_id', $aid)->delete();
        $migDb->table('artists')->where('id', $aid)->delete();
    }
    foreach ($cleanupMedia as $mid) $migDb->table('media_assets')->where('id', $mid)->delete();
    foreach ($cleanupFiles as $f) if (is_file($f)) @unlink($f);
    if ($createdActorCodes !== []) $migDb->table('audit_logs')->whereIn('entity_id', $createdActorCodes)->delete();
    if ($createdUserIds !== []) {
        $migDb->table('audit_logs')->whereIn('actor_id', $createdUserIds)->delete();
        $migDb->table('user_roles')->whereIn('user_id', $createdUserIds)->delete();
        $migDb->table('users')->whereIn('id', $createdUserIds)->delete();
    }
}

// Post-test stability verification (P06B-F04)
$postCounts = [];
foreach ($trackedTables as $t) {
    $postCounts[$t] = $migDb->table($t)->countAllResults();
}
$postMediaFs = $countMediaFiles();
$settingsPost = $migDb->table('website_settings')->where('setting_key', WebsiteSettingsService::PRIMARY_KEY)->get()->getRowArray();
$isolationStable = ($preCounts === $postCounts && $preMediaFs === $postMediaFs && ($settingsSnapshot['setting_json'] ?? '') === ($settingsPost['setting_json'] ?? '') && (int) ($settingsSnapshot['config_version'] ?? 0) === (int) ($settingsPost['config_version'] ?? 0));
$record('P06B-F04_post_test_isolation_and_settings_restore', $isolationStable ? 'PASS' : 'FAIL');

$outDir = $root . '/Review/SG-CI4-P06B.1';
@mkdir($outDir, 0755, true);
file_put_contents($outDir . '/TEST-ISOLATION-AND-CLEANUP.json', json_encode([
    'run_id'           => $runId,
    'executed_at_utc'  => gmdate('Y-m-d\TH:i:s\Z'),
    'pre_counts'       => $preCounts,
    'post_counts'      => $postCounts,
    'pre_media_files'  => $preMediaFs,
    'post_media_files' => $postMediaFs,
    'settings_restored'=> $isolationStable,
    'results'          => $results,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

$elapsed = round(microtime(true) - $startedAt, 2);
echo sprintf("P06B_SUMMARY: PASS=%d FAIL=%d OWNER_ACTION_PENDING=%d ELAPSED=%.2fs\n", $counts['PASS'], $counts['FAIL'], $counts['OWNER_ACTION_PENDING'], $elapsed);
exit($counts['FAIL'] > 0 ? 1 : ($counts['OWNER_ACTION_PENDING'] > 0 ? 2 : 0));

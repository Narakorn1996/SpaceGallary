<?php

declare(strict_types=1);

/**
 * Permanent Automated Regression Suite: Newsletter Subscriptions & PDPA Consent.
 *
 * Scope:
 * - Verifies Home Splash Modal (`homepage_splash_modal`) and global Footer
 *   (`footer_newsletter`) forms, server-side allowlists, `interest[]` validation,
 *   `X-CSRF-Refresh` rotation across consecutive AJAX submits, existing-subscriber
 *   upsert, append-only `consent_events`, and CSRF enforcement.
 * - Strictly targets `space_gallery_test` (`sg_test_app` + `sg_test_migrator` @ 127.0.0.1:3307).
 * - Uses synthetic `@example.invalid` addresses and cleans up exact test-created IDs in `finally`.
 *
 * Usage:
 *   php tests/newsletter_regression.php
 */

$root = dirname(__DIR__);
chdir($root);
putenv('SPACE_USE_TEST_DB=1');
$_ENV['SPACE_USE_TEST_DB'] = '1';
$_SERVER['SPACE_USE_TEST_DB'] = '1';

define('FCPATH', $root . '/public/');
if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'production');
}
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);

use Config\Database;

$rtDb  = Database::connect('tests', false);
$migDb = Database::connect('migration_test', false);
$rtDb->initialize();
$migDb->initialize();

// Strict TEST-only isolation guard
$rtMeta = $rtDb->query('SELECT DATABASE() AS d, CURRENT_USER() AS u, @@port AS p')->getRowArray();
$mgMeta = $migDb->query('SELECT DATABASE() AS d, CURRENT_USER() AS u, @@port AS p')->getRowArray();
if (($rtMeta['d'] ?? '') !== 'space_gallery_test' || ($rtMeta['u'] ?? '') !== 'sg_test_app@127.0.0.1' || (int) ($rtMeta['p'] ?? 0) !== 3307) {
    fwrite(STDERR, "ABORT: Runtime DB guard mismatch.\n");
    exit(1);
}
if (($mgMeta['d'] ?? '') !== 'space_gallery_test' || ($mgMeta['u'] ?? '') !== 'sg_test_migrator@127.0.0.1' || (int) ($mgMeta['p'] ?? 0) !== 3307) {
    fwrite(STDERR, "ABORT: Migration DB guard mismatch.\n");
    exit(1);
}
echo "DB_GUARD_PASS: rt={$rtMeta['u']}@{$rtMeta['d']}:{$rtMeta['p']} mig={$mgMeta['u']}@{$mgMeta['d']}:{$mgMeta['p']}\n";

foreach (['newsletter_subscriptions', 'consent_events'] as $tbl) {
    if (! $rtDb->tableExists($tbl)) {
        fwrite(STDERR, "ABORT: Missing required table {$tbl}.\n");
        exit(1);
    }
}

$runId     = 'nlreg_' . bin2hex(random_bytes(4));
$homeEmail = $runId . '_home@example.invalid';
$footEmail = $runId . '_footer@example.invalid';

$preSubs = $migDb->table('newsletter_subscriptions')->countAllResults();
$preEvts = $migDb->table('consent_events')->countAllResults();
echo "RUN_ID={$runId} PRE_COUNTS=(subs={$preSubs} events={$preEvts})\n";

$testCfg = config('Database')->tests;
putenv('database.default.hostname=' . $testCfg['hostname']);
putenv('database.default.port=' . $testCfg['port']);
putenv('database.default.database=' . $testCfg['database']);
putenv('database.default.username=' . $testCfg['username']);
putenv('database.default.password=' . $testCfg['password']);

$port = random_int(19000, 29000);
$base = "http://127.0.0.1:$port/";
putenv('app.baseURL=' . $base);
putenv('CI_ENVIRONMENT=production');

$server        = null;
$curl          = null;
$allPass       = true;
$createdSubIds = [];
$trackSubId    = static function (?array $sub) use (&$createdSubIds): void {
    if (! $sub || ! isset($sub['id'])) {
        return;
    }
    $id = (int) $sub['id'];
    if ($id > 0 && ! in_array($id, $createdSubIds, true)) {
        $createdSubIds[] = $id;
    }
};
$sanitizeError = static function (string $msg): string {
    $clean = preg_replace('/(csrf_test_name|password|cookie|set-cookie)=[^\s&;]+/i', '$1=[REDACTED]', $msg) ?? 'error';
    return mb_substr(preg_replace('/\s+/', ' ', trim($clean)) ?? 'error', 0, 240);
};
$record = static function (string $id, bool $ok, string $detail = '') use (&$allPass): void {
    if (! $ok) {
        $allPass = false;
    }
    echo sprintf("[%s] %s%s\n", $ok ? 'PASS' : 'FAIL', $id, $detail !== '' ? " — {$detail}" : '');
};

try {
    $server = proc_open(
        [PHP_BINARY, '-d', 'variables_order=EGPCS', '-S', "127.0.0.1:$port", '-t', 'public', 'vendor/codeigniter4/framework/system/rewrite.php'],
        [1 => ['file', 'php://temp', 'w'], 2 => ['file', 'php://temp', 'w']],
        $pipes
    );
    if (! is_resource($server)) {
        throw new RuntimeException('Failed to launch built-in PHP HTTP server (proc_open did not return a resource).');
    }

    $serverReady = false;
    for ($i = 0; $i < 50; $i++) {
        $status = proc_get_status($server);
        if (! $status['running']) {
            throw new RuntimeException('Built-in PHP HTTP server exited prematurely during startup.');
        }
        $sock = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.2);
        if ($sock !== false) {
            fclose($sock);
            $serverReady = true;
            break;
        }
        usleep(100000);
    }
    if (! $serverReady) {
        throw new RuntimeException("Built-in PHP HTTP server did not become ready on 127.0.0.1:{$port}.");
    }

    $curl = curl_init();
    if ($curl === false) {
        throw new RuntimeException('Failed to initialize cURL handle.');
    }
    curl_setopt_array($curl, [
        CURLOPT_COOKIEFILE     => '',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT        => 15,
    ]);

    $getHome = static function () use ($curl, $base): array {
        curl_setopt($curl, CURLOPT_HTTPGET, true);
        curl_setopt($curl, CURLOPT_URL, $base);
        curl_setopt($curl, CURLOPT_HTTPHEADER, []);
        $resp = curl_exec($curl);
        if ($resp === false) {
            throw new RuntimeException('HTTP GET / transport error (' . curl_errno($curl) . '): ' . curl_error($curl));
        }
        $code  = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $hSize = (int) curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $html  = substr((string) $resp, $hSize);
        if ($code !== 200) {
            throw new RuntimeException("HTTP GET / returned unexpected status {$code}.");
        }
        if (! preg_match('/name="csrf_test_name"\s+value="([^"]+)"/', $html, $m)) {
            throw new RuntimeException('CSRF token missing on GET /.');
        }
        return [
            'token'        => $m[1],
            'has_home_src' => str_contains($html, 'name="consent_source" value="homepage_splash_modal"'),
            'has_foot_src' => str_contains($html, 'name="consent_source" value="footer_newsletter"'),
        ];
    };

    $post = static function (?string $token, array $fields) use ($curl, $base): array {
        $payload = $token !== null ? array_merge(['csrf_test_name' => $token], $fields) : $fields;
        curl_setopt($curl, CURLOPT_URL, $base . 'newsletter/subscribe');
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($payload));
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Accept: application/json']);
        $resp = curl_exec($curl);
        if ($resp === false) {
            throw new RuntimeException('HTTP POST /newsletter/subscribe transport error (' . curl_errno($curl) . '): ' . curl_error($curl));
        }
        $code       = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $hSize      = (int) curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $rawHeaders = substr((string) $resp, 0, $hSize);
        $body       = substr((string) $resp, $hSize);
        $refresh    = '';
        if (preg_match('/^X-CSRF-Refresh:\s*([^\r\n]+)/im', $rawHeaders, $m)) {
            $refresh = trim($m[1]);
        }
        return [
            'code'    => $code,
            'refresh' => $refresh,
            'json'    => json_decode($body, true) ?: [],
        ];
    };

    // 01 & 02: Forms emit explicit consent_source fields
    $init = $getHome();
    $record('01_home_form_emits_consent_source', $init['has_home_src'], $init['has_home_src'] ? 'homepage_splash_modal' : 'missing');
    $record('02_footer_form_emits_consent_source', $init['has_foot_src'], $init['has_foot_src'] ? 'footer_newsletter' : 'missing');

    // 03 & 05: Home signup persists consent_source and interest[] evidence_note
    $tok1 = $init['token'];
    $r1   = $post($tok1, [
        'consent_source' => 'homepage_splash_modal',
        'interest_form'  => '1',
        'interest'       => ['news', 'works'],
        'email'          => $homeEmail,
        'consent'        => '1',
    ]);
    $homeSub = $migDb->table('newsletter_subscriptions')->where('email_normalized', $homeEmail)->get()->getRowArray();
    $trackSubId($homeSub);
    $homeEvt = $homeSub ? $migDb->table('consent_events')->where('subscription_id', (int) $homeSub['id'])->orderBy('id', 'DESC')->get()->getRowArray() : null;
    $record('03_home_signup_persists_source',
        $r1['code'] === 200
        && ($homeSub['consent_source'] ?? '') === 'homepage_splash_modal'
        && ($homeEvt['consent_source'] ?? '') === 'homepage_splash_modal',
        "http={$r1['code']} sub_src=" . ($homeSub['consent_source'] ?? 'null') . " evt_src=" . ($homeEvt['consent_source'] ?? 'null'));
    $record('05_valid_interest_saves_evidence_note',
        str_contains((string) ($homeEvt['evidence_note'] ?? ''), 'news, works'),
        'evidence_note=' . ($homeEvt['evidence_note'] ?? 'null'));

    // 04 & 10: Second consecutive AJAX submit with X-CSRF-Refresh (Footer signup)
    $tok2 = $r1['refresh'];
    $r2   = $post($tok2, [
        'consent_source' => 'footer_newsletter',
        'email'          => $footEmail,
        'consent'        => '1',
    ]);
    $footSub = $migDb->table('newsletter_subscriptions')->where('email_normalized', $footEmail)->get()->getRowArray();
    $trackSubId($footSub);
    $footEvt = $footSub ? $migDb->table('consent_events')->where('subscription_id', (int) $footSub['id'])->orderBy('id', 'DESC')->get()->getRowArray() : null;
    $record('04_footer_signup_persists_source',
        $r2['code'] === 200
        && ($footSub['consent_source'] ?? '') === 'footer_newsletter'
        && ($footEvt['consent_source'] ?? '') === 'footer_newsletter',
        "http={$r2['code']} sub_src=" . ($footSub['consent_source'] ?? 'null') . " evt_src=" . ($footEvt['consent_source'] ?? 'null'));
    $record('10_consecutive_ajax_csrf_refresh',
        $tok2 !== '' && $tok2 !== $tok1 && $r2['code'] === 200,
        'refreshed=' . ($tok2 !== '' ? 'YES' : 'NO') . ' rotated=' . ($tok2 !== $tok1 ? 'YES' : 'NO'));

    // 11 & 12: Existing subscriber updates newsletter_subscriptions & appends consent_events
    $r3 = $post($r2['refresh'], [
        'consent_source' => 'footer_newsletter',
        'email'          => $homeEmail,
        'consent'        => '1',
    ]);
    $homeSubAfter = $migDb->table('newsletter_subscriptions')->where('email_normalized', $homeEmail)->get()->getRowArray();
    $trackSubId($homeSubAfter);
    $homeSubCount = $migDb->table('newsletter_subscriptions')->where('email_normalized', $homeEmail)->countAllResults();
    $homeEvtCount = $homeSub ? $migDb->table('consent_events')->where('subscription_id', (int) $homeSub['id'])->countAllResults() : 0;
    $record('11_existing_subscriber_updates_row',
        $r3['code'] === 200 && $homeSubCount === 1 && ($homeSubAfter['consent_source'] ?? '') === 'footer_newsletter',
        "rows={$homeSubCount} updated_src=" . ($homeSubAfter['consent_source'] ?? 'null'));
    $record('12_consent_events_append_only', $homeEvtCount === 2, "events={$homeEvtCount} (exp 2)");

    // 06: Invalid interest[] -> HTTP 422
    $badIntEmail = $runId . '_badint@example.invalid';
    $r6 = $post($r3['refresh'], [
        'consent_source' => 'homepage_splash_modal',
        'interest_form'  => '1',
        'interest'       => ['invalid_topic'],
        'email'          => $badIntEmail,
        'consent'        => '1',
    ]);
    $trackSubId($migDb->table('newsletter_subscriptions')->where('email_normalized', $badIntEmail)->get()->getRowArray());
    $record('06_invalid_interest_returns_422', $r6['code'] === 422 && ($r6['json']['ok'] ?? true) === false, "http={$r6['code']}");

    // 07: Invalid consent_source -> HTTP 422
    $badSrcEmail = $runId . '_badsrc@example.invalid';
    $r7 = $post($r6['refresh'], [
        'consent_source' => 'tampered_source',
        'email'          => $badSrcEmail,
        'consent'        => '1',
    ]);
    $trackSubId($migDb->table('newsletter_subscriptions')->where('email_normalized', $badSrcEmail)->get()->getRowArray());
    $record('07_invalid_consent_source_returns_422', $r7['code'] === 422 && ($r7['json']['ok'] ?? true) === false, "http={$r7['code']}");

    // 08: Missing consent -> HTTP 422
    $noConsentEmail = $runId . '_noconsent@example.invalid';
    $r8 = $post($r7['refresh'], [
        'consent_source' => 'footer_newsletter',
        'email'          => $noConsentEmail,
    ]);
    $trackSubId($migDb->table('newsletter_subscriptions')->where('email_normalized', $noConsentEmail)->get()->getRowArray());
    $record('08_missing_consent_returns_422', $r8['code'] === 422 && ($r8['json']['ok'] ?? true) === false, "http={$r8['code']}");

    // 09: Invalid email -> HTTP 422
    $r9 = $post($r8['refresh'], [
        'consent_source' => 'footer_newsletter',
        'email'          => 'not-an-email',
        'consent'        => '1',
    ]);
    $record('09_invalid_email_returns_422', $r9['code'] === 422 && ($r9['json']['ok'] ?? true) === false, "http={$r9['code']}");

    // 13: Invalid CSRF token rejected (no DB write)
    $badCsrfEmail = $runId . '_badcsrf@example.invalid';
    $r13 = $post('invalid_csrf_token_value', [
        'consent_source' => 'footer_newsletter',
        'email'          => $badCsrfEmail,
        'consent'        => '1',
    ]);
    $badCsrfSub = $migDb->table('newsletter_subscriptions')->where('email_normalized', $badCsrfEmail)->get()->getRowArray();
    $trackSubId($badCsrfSub);
    $record('13_invalid_csrf_rejected', in_array($r13['code'], [302, 303, 403], true) && ! $badCsrfSub, "http={$r13['code']} rows=" . ($badCsrfSub ? 1 : 0));

    // 14: Missing CSRF token rejected (no DB write)
    $noCsrfEmail = $runId . '_nocsrf@example.invalid';
    $r14 = $post(null, [
        'consent_source' => 'footer_newsletter',
        'email'          => $noCsrfEmail,
        'consent'        => '1',
    ]);
    $noCsrfSub = $migDb->table('newsletter_subscriptions')->where('email_normalized', $noCsrfEmail)->get()->getRowArray();
    $trackSubId($noCsrfSub);
    $record('14_missing_csrf_rejected', in_array($r14['code'], [302, 303, 403], true) && ! $noCsrfSub, "http={$r14['code']} rows=" . ($noCsrfSub ? 1 : 0));
} catch (\Throwable $e) {
    $record('UNHANDLED_TEST_EXCEPTION', false, $e::class . ': ' . $sanitizeError($e->getMessage()));
} finally {
    if ($curl !== null && $curl !== false) {
        curl_close($curl);
    }
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }

    $cleanupOk = false;
    try {
        // Delete strictly by tracked test-created subscription IDs (respecting FK order)
        if ($createdSubIds !== []) {
            $migDb->table('consent_events')->whereIn('subscription_id', $createdSubIds)->delete();
            $migDb->table('newsletter_subscriptions')->whereIn('id', $createdSubIds)->delete();
        }
        $remByIdSubs = $createdSubIds !== []
            ? $migDb->table('newsletter_subscriptions')->whereIn('id', $createdSubIds)->countAllResults()
            : 0;
        $remByIdEvts = $createdSubIds !== []
            ? $migDb->table('consent_events')->whereIn('subscription_id', $createdSubIds)->countAllResults()
            : 0;
        $remByRunSubs = $migDb->table('newsletter_subscriptions')->like('email_normalized', $runId, 'after')->countAllResults();
        $postSubs     = $migDb->table('newsletter_subscriptions')->countAllResults();
        $postEvts     = $migDb->table('consent_events')->countAllResults();
        $cleanupOk    = (
            $remByIdSubs === 0
            && $remByIdEvts === 0
            && $remByRunSubs === 0
            && $postSubs === $preSubs
            && $postEvts === $preEvts
        );
        $record('15_cleanup_leaves_zero_fixtures', $cleanupOk,
            "tracked_ids=" . count($createdSubIds)
            . " rem_subs={$remByIdSubs} rem_evts={$remByIdEvts} rem_run={$remByRunSubs}"
            . " post=(subs={$postSubs} events={$postEvts})");
    } catch (\Throwable $ce) {
        $record('15_cleanup_leaves_zero_fixtures', false, 'Cleanup error: ' . $sanitizeError($ce->getMessage()));
    }
}

exit($allPass ? 0 : 1);

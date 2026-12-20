<?php

require __DIR__ . '/../app/Config/SitePages.php';
chdir(dirname(__DIR__));

// Bootstrap CI4 minimally to provision an ephemeral smoke admin in space_gallery_test (never space_gallery_dev)
define('FCPATH', __DIR__ . '/../public/');
if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'production');
}
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);

$migDb = \Config\Database::connect('migration_test', false);
$migDb->initialize();
$password = bin2hex(random_bytes(20));
$smokeCode = 'smoke-' . bin2hex(random_bytes(4));
$sys = $migDb->table('users')->where('actor_code', 'sys-core')->get()->getRowArray();
$role = $migDb->table('roles')->where('role_key', 'super_admin')->get()->getRowArray();
$now = gmdate('Y-m-d H:i:s') . '.000000';
$migDb->table('users')->insert([
    'actor_code' => $smokeCode, 'email' => $smokeCode . '@example.invalid',
    'display_name' => 'Smoke Admin', 'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'actor_type' => 'admin_user', 'is_active' => 1, 'created_by' => (int) $sys['id'], 'created_at' => $now,
]);
$smokeUserId = (int) $migDb->insertID();
$migDb->table('user_roles')->insert([
    'user_id' => $smokeUserId, 'role_id' => (int) $role['id'], 'created_by' => (int) $sys['id'], 'created_at' => $now,
]);

$testCfg = config('Database')->tests;
putenv('database.default.hostname=' . $testCfg['hostname']);
putenv('database.default.port=' . $testCfg['port']);
putenv('database.default.database=' . $testCfg['database']);
putenv('database.default.username=' . $testCfg['username']);
putenv('database.default.password=' . $testCfg['password']);

$port = random_int(18000, 29000);
$base = "http://127.0.0.1:$port/";
putenv('SPACE_USE_TEST_DB=1');
putenv('app.baseURL=' . $base);
putenv('CI_ENVIRONMENT=production');
$server = proc_open([PHP_BINARY, '-d', 'variables_order=EGPCS', '-S', "127.0.0.1:$port", '-t', 'public', 'vendor/codeigniter4/framework/system/rewrite.php'],
    [1 => ['file', 'php://temp', 'w'], 2 => ['file', 'php://temp', 'w']], $pipes);
try {
    for ($i = 0; $i < 50; $i++) {
        if ($socket = @fsockopen('127.0.0.1', $port)) {
            fclose($socket);
            break;
        }
        usleep(100000);
    }
    $curl = curl_init();
    curl_setopt_array($curl, [CURLOPT_COOKIEFILE => '', CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20]);
    $get = static function (string $path, int $expected = 200, ?array $post = null) use ($curl, $base): string {
        curl_setopt($curl, CURLOPT_URL, $base . $path);
        if ($post !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post));
        } else {
            curl_setopt($curl, CURLOPT_HTTPGET, true);
        }
        $body = curl_exec($curl);
        $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if ($code !== $expected || ($code === 200 && ! $body)) {
            throw new RuntimeException("$path expected $expected, got $code " . curl_error($curl));
        }
        return $body;
    };
    $token = static function ($html) {
        if (! preg_match('/name="csrf_test_name"\s+value="([^"]+)"/', $html, $match)) {
            throw new RuntimeException('CSRF token missing');
        }
        return ['csrf_test_name' => $match[1]];
    };
    $redirect = static function (string $path, string $target) use ($get, $curl, $base): void {
        $get($path, 302);
        if (curl_getinfo($curl, CURLINFO_REDIRECT_URL) !== $base . $target) {
            throw new RuntimeException("Wrong redirect from $path to " . curl_getinfo($curl, CURLINFO_REDIRECT_URL));
        }
    };
    $checkPage = static function (string $path, string $page, bool $admin = false) use ($get, $base): string {
        $html = $get($path);
        foreach (['data-page="' . $page . '"', 'data-root="' . $base . '"',
            $admin ? 'class="sidebar"' : '<nav>', $admin ? 'backend/logout' : 'assets/css/style.css'] as $marker) {
            if (! str_contains(html_entity_decode($html), $marker)) {
                throw new RuntimeException("Missing $marker on $page");
            }
        }
        if (preg_match('~(?:href|src)="[^"]*\.html(?:\?|#|")~', $html)) {
            throw new RuntimeException("Legacy link on $page");
        }
        return $html;
    };
    $redirect('frontend/index.html', '');
    foreach (Config\SitePages::FRONTEND as $page => [$path]) {
        $redirect("$page.html", $path);
        if (in_array($page, ['wine', 'wine-detail'], true)) {
            $get($path, 404);
        } elseif ($page !== 'demo-settings') {
            $checkPage($path, $page);
        }
    }
    $redirect('demo-settings', 'backend/login');
    $redirect('artist.html?artist=demo', 'artist?artist=demo');
    foreach (['artists' => 'artist', 'journal' => 'journal-detail'] as $section => $page) {
        if (! str_contains($checkPage("$section/test-slug", $page), 'data-slug="test-slug"')) {
            throw new RuntimeException("Missing slug for $section");
        }
    }
    foreach (Config\SitePages::BACKEND as $page => [$path]) {
        $redirect("backend/$page.html", $path);
        $redirect($path, 'backend/login');
    }
    foreach (['assets/js/main.js', 'assets/js/data.js', 'assets/css/style.css', 'assets/brand/mainlogo-light.png', 'assets/brand/mainlogo-web.png', 'assets/admin/css/admin-style.css', 'assets/admin/js/admin-main.js'] as $asset) {
        if (str_contains($get($asset), '../FrontEnd/')) {
            throw new RuntimeException("Unmapped path in $asset");
        }
    }
    $get('backend/api/save_customer.php', 404);
    $get('unknown.html', 404);
    $credentials = ['username' => $smokeCode, 'password' => $password];
    $get('backend/login', 303, $credentials);
    $redirect('backend', 'backend/login');
    $get('backend/login', 303, $token($get('backend/login')) + ['password' => 'invalid'] + $credentials);
    $redirect('backend', 'backend/login');
    $get('backend/login', 303, $token($get('backend/login')) + $credentials);
    foreach (Config\SitePages::BACKEND as $page => [$path]) {
        $html = $checkPage($path, $page, true);
    }
    $checkPage('demo-settings', 'demo-settings');
    $get('backend/logout', 303, $token($html));
    $redirect('backend', 'backend/login');
    echo "PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout\n";
} finally {
    proc_terminate($server);
    proc_close($server);
    $migDb->table('audit_logs')->where('actor_id', $smokeUserId)->delete();
    $migDb->table('user_roles')->where('user_id', $smokeUserId)->delete();
    $migDb->table('users')->where('id', $smokeUserId)->delete();
}

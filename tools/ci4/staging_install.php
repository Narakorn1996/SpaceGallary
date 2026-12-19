<?php

/**
 * Portable Restricted-Staging Database Installer (SG-CI4-P07A.1 — D01 / D02).
 *
 * Runs CI4 migrations and the verified 5-seeder sequence against an explicit
 * staging or isolated rehearsal MariaDB target using a dedicated migration
 * connection, without persisting migration credentials in the web runtime .env.
 *
 * Local DEV/TEST databases (space_gallery_dev, space_gallery_test) are blocked
 * here by design — continue using tools/ci4/migrate.php and tools/ci4/seed.php
 * for local development and automated test suites.
 *
 * Usage:
 *   php tools/ci4/staging_install.php \
 *     --host=127.0.0.1 --port=3306 --database=user_staging_db \
 *     --user=user_migrator --confirm-db=user_staging_db \
 *     --action=preflight|migrate|seed|install|verify
 *
 * Password Supply:
 *   Interactive hidden prompt by default, or temporary environment variable
 *   SG_INSTALL_DB_PASS (never pass passwords in CLI arguments).
 *
 * Exit Codes:
 *   0 = Success
 *   1 = Validation, target guard, connectivity, or execution failure
 */

$root = dirname(__DIR__, 2);
define('FCPATH', $root . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'production');
}
chdir(FCPATH);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);

$opts = getopt('', [
    'host:',
    'port:',
    'database:',
    'user:',
    'confirm-db:',
    'action:',
]);

$host      = trim((string) ($opts['host'] ?? ''));
$port      = (int) ($opts['port'] ?? 0);
$database  = trim((string) ($opts['database'] ?? ''));
$user      = trim((string) ($opts['user'] ?? ''));
$confirmDb = trim((string) ($opts['confirm-db'] ?? ''));
$action    = trim((string) ($opts['action'] ?? ''));

$validActions = ['preflight', 'migrate', 'seed', 'install', 'verify'];
if ($host === '' || $port <= 0 || $port > 65535 || $database === '' || $user === '' || $confirmDb === '' || ! in_array($action, $validActions, true)) {
    fwrite(STDERR, "BLOCKED: Required flags: --host, --port, --database, --user, --confirm-db, --action (preflight|migrate|seed|install|verify).\n");
    exit(1);
}

if ($database !== $confirmDb) {
    fwrite(STDERR, "BLOCKED: --database and --confirm-db must match exactly.\n");
    exit(1);
}

// Protect local DEV and TEST databases from accidental portable installer execution.
$protectedLocalDbs = ['space_gallery_dev', 'space_gallery_test', 'mysql', 'information_schema', 'performance_schema', 'sys'];
if (in_array(strtolower($database), $protectedLocalDbs, true)) {
    fwrite(STDERR, "BLOCKED: Refusing to target protected/local database '{$database}'. Use tools/ci4/migrate.php and tools/ci4/seed.php for local DEV/TEST.\n");
    exit(1);
}

// Reject root and known runtime-only accounts for migration operations (IR-P07A-R05).
$lowerUser = strtolower($user);
if ($lowerUser === 'root' || str_starts_with($lowerUser, 'root@') || in_array($lowerUser, ['sg_app', 'sg_test_app', 'sg_reh_app', 'mariadb.sys'], true)) {
    fwrite(STDERR, "BLOCKED: Refusing to run migrations with root or runtime-only account '{$user}'. Use a dedicated migration account.\n");
    exit(1);
}

$readHiddenPrompt = static function (string $prompt): string {
    fwrite(STDOUT, $prompt);
    if (PHP_OS_FAMILY === 'Windows') {
        $cmd = 'powershell -NoProfile -Command "$s = Read-Host -AsSecureString; [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($s))"';
        $val = trim((string) shell_exec($cmd));
        fwrite(STDOUT, "\n");
        return $val;
    }
    if (function_exists('shell_exec')) {
        @shell_exec('stty -echo');
        $val = trim((string) fgets(STDIN));
        @shell_exec('stty echo');
        fwrite(STDOUT, "\n");
        return $val;
    }
    return trim((string) fgets(STDIN));
};

$envPass = getenv('SG_INSTALL_DB_PASS');
$password = ($envPass !== false && $envPass !== '')
    ? (string) $envPass
    : $readHiddenPrompt("Enter migration DB password for {$user}@{$host}:{$port} (hidden): ");

$connConfig = [
    'DSN'        => '',
    'hostname'   => $host,
    'username'   => $user,
    'password'   => $password,
    'database'   => $database,
    'DBDriver'   => 'MySQLi',
    'DBPrefix'   => '',
    'pConnect'   => false,
    'DBDebug'    => false,
    'charset'    => 'utf8mb4',
    'DBCollat'   => 'utf8mb4_unicode_ci',
    'swapPre'    => '',
    'encrypt'    => false,
    'compress'   => false,
    'strictOn'   => true,
    'failover'   => [],
    'port'       => $port,
    'dateFormat' => [
        'date'     => 'Y-m-d',
        'datetime' => 'Y-m-d H:i:s',
        'time'     => 'H:i:s',
    ],
];
$password = '';

try {
    $db = \Config\Database::connect($connConfig, false);
    $db->initialize();

    $meta = $db->query(
        'SELECT VERSION() AS v, @@port AS p, DATABASE() AS d, CURRENT_USER() AS u, CONNECTION_ID() AS cid, @@character_set_database AS cs, @@collation_database AS col'
    )->getRowArray();

    if (! $meta || ($meta['d'] ?? '') !== $confirmDb) {
        fwrite(STDERR, "TARGET_GUARD_FAILED: Connected database does not match --confirm-db.\n");
        exit(1);
    }

    $serverVersion = (string) ($meta['v'] ?? '');
    $connectedPort = (int) ($meta['p'] ?? 0);
    $connectedUser = strtolower((string) ($meta['u'] ?? ''));
    $isMariaDb = stripos($serverVersion, 'MariaDB') !== false;
    $charset = strtolower((string) ($meta['cs'] ?? ''));

    echo "TARGET_VERIFIED: db={$meta['d']} port={$meta['p']} user={$meta['u']} version={$serverVersion} charset={$meta['cs']} collation={$meta['col']} cid={$meta['cid']}\n";

    if ($connectedPort !== $port) {
        fwrite(STDERR, "TARGET_GUARD_FAILED: Connected port {$connectedPort} does not match requested port {$port}.\n");
        exit(1);
    }
    $expectedUserName = explode('@', $lowerUser)[0];
    $connectedUserName = explode('@', $connectedUser)[0];
    if ($connectedUserName === '' || $connectedUserName !== $expectedUserName) {
        fwrite(STDERR, "TARGET_GUARD_FAILED: Connected account '{$meta['u']}' does not match authorized migration user '{$user}'.\n");
        exit(1);
    }
    if ($connectedUserName === 'root' || in_array($connectedUserName, ['sg_app', 'sg_test_app', 'sg_reh_app', 'mariadb.sys'], true)) {
        fwrite(STDERR, "TARGET_GUARD_FAILED: Connected account '{$meta['u']}' is not permitted for migration operations.\n");
        exit(1);
    }
    if (! $isMariaDb) {
        fwrite(STDERR, "TARGET_GUARD_FAILED: Server does not report MariaDB (got: {$serverVersion}).\n");
        exit(1);
    }
    if ($charset !== 'utf8mb4') {
        fwrite(STDERR, "BLOCKED: Database default character set must be utf8mb4 (got: {$charset}).\n");
        exit(1);
    }

    if ($action === 'preflight') {
        $tables = $db->query(
            'SELECT COUNT(*) AS c FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()'
        )->getRowArray();
        echo "PREFLIGHT_PASS: existing_tables=" . (int) ($tables['c'] ?? 0) . "\n";
        exit(0);
    }

    // Verified canonical 5-seeder execution order (D01)
    $seederOrder = [
        'SharedFoundationSeeder',
        'ArtistsSliceSeeder',
        'Phase05bP0Seeder',
        'Phase06aRbacSeeder',
        'Phase06bRbacSeeder',
    ];

    if ($action === 'migrate' || $action === 'install') {
        $migCfg = config('Migrations');
        $runner = \Config\Services::migrations($migCfg, $db, false);
        $runner->setGroup('staging_installer');
        $ok = $runner->latest('staging_installer');
        if ($ok === false) {
            fwrite(STDERR, "MIGRATE_FAILED: " . implode('; ', $runner->getCliMessages()) . "\n");
            exit(1);
        }
        $history = $db->table($migCfg->table)->orderBy('id', 'ASC')->get()->getResultArray();
        echo "MIGRATE_PASS: applied_migrations=" . count($history) . "\n";
        foreach ($history as $row) {
            echo "  [batch={$row['batch']}] {$row['version']} {$row['class']}\n";
        }
    }

    if ($action === 'seed' || $action === 'install') {
        foreach ($seederOrder as $seederName) {
            $seederClass = 'App\\Database\\Seeds\\' . $seederName;
            if (! class_exists($seederClass)) {
                fwrite(STDERR, "SEEDER_MISSING: {$seederClass}\n");
                exit(1);
            }
            $seeder = new $seederClass(new \Config\Database(), $db);
            $seeder->run();
            echo "SEEDER_PASS: {$seederName}\n";
        }
    }

    if ($action === 'verify' || $action === 'install') {
        $tableCount = (int) ($db->query('SELECT COUNT(*) AS c FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()')->getRowArray()['c'] ?? 0);
        $fkCount    = (int) ($db->query('SELECT COUNT(*) AS c FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE()')->getRowArray()['c'] ?? 0);
        $roles      = (int) $db->table('roles')->countAllResults();
        $perms      = (int) $db->table('permissions')->countAllResults();
        $rolePerms  = (int) $db->table('role_permissions')->countAllResults();
        $artists    = (int) $db->table('artists')->countAllResults();
        $artworks   = (int) $db->table('artworks')->countAllResults();
        $exhs       = (int) $db->table('exhibitions')->countAllResults();
        $spaces     = (int) $db->table('spaces')->countAllResults();
        $settings   = $db->table('website_settings')->where('setting_key', 'site_config_v1')->get()->getRowArray();

        $checksOk = (
            $tableCount === 25
            && $fkCount === 70
            && $roles === 3
            && $perms === 21
            && $rolePerms === 47
            && $artists >= 3
            && $artworks >= 13
            && $exhs >= 1
            && $spaces >= 3
            && is_array($settings)
        );

        echo "VERIFY_COUNTS: tables={$tableCount} fks={$fkCount} roles={$roles} perms={$perms} role_perms={$rolePerms} artists={$artists} artworks={$artworks} exhibitions={$exhs} spaces={$spaces} site_config_v1=" . (is_array($settings) ? 'YES' : 'NO') . "\n";

        if (! $checksOk) {
            fwrite(STDERR, "VERIFY_FAILED: Post-installation schema or seed counts did not match expected P0 baseline.\n");
            exit(1);
        }
        echo "INSTALL_VERIFY_PASS: {$meta['d']}\n";
    }

    exit(0);
} catch (\Throwable $e) {
    fwrite(STDERR, "INSTALL_ERROR: Operation failed safely (details redacted to avoid credential exposure).\n");
    exit(1);
}

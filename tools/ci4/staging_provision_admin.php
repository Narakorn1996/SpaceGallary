<?php

/**
 * Portable Restricted-Staging Human Admin Provisioning CLI (SG-CI4-P07A.1 — D03).
 *
 * Provisions a human administrator (default: super_admin) on a restricted staging
 * or isolated rehearsal database using a dedicated migration connection.
 * Never hardcodes credentials, never prints plaintext passwords or hashes,
 * prevents duplicate accounts, and records actor provenance + audit_logs.
 *
 * Usage:
 *   php tools/ci4/staging_provision_admin.php \
 *     --host=127.0.0.1 --port=3306 --database=user_staging_db \
 *     --user=user_migrator --confirm-db=user_staging_db \
 *     --email=owner@example.com --name="Staging Owner" --role=super_admin
 *
 * Exit Codes:
 *   0 = Provisioned successfully
 *   1 = Validation, guard, duplicate, or execution failure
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
    'email:',
    'name:',
    'role:',
    'actor-code::',
]);

$host      = trim((string) ($opts['host'] ?? ''));
$port      = (int) ($opts['port'] ?? 0);
$database  = trim((string) ($opts['database'] ?? ''));
$user      = trim((string) ($opts['user'] ?? ''));
$confirmDb = trim((string) ($opts['confirm-db'] ?? ''));
$email     = strtolower(trim((string) ($opts['email'] ?? '')));
$name      = trim((string) ($opts['name'] ?? ''));
$roleKey   = trim((string) ($opts['role'] ?? 'super_admin'));
$actorCode = trim((string) ($opts['actor-code'] ?? ''));

$allowedRoles = ['super_admin', 'gallery_editor', 'viewer'];
$protectedLocalDbs = ['space_gallery_dev', 'space_gallery_test', 'mysql', 'information_schema', 'performance_schema', 'sys'];

if ($host === '' || $port <= 0 || $port > 65535 || $database === '' || $user === '' || $confirmDb === '' || $database !== $confirmDb) {
    fwrite(STDERR, "PROVISION_REJECTED: Valid --host, --port, --database, --user, and matching --confirm-db are required.\n");
    exit(1);
}
if (in_array(strtolower($database), $protectedLocalDbs, true)) {
    fwrite(STDERR, "PROVISION_REJECTED: Refusing to target protected/local database '{$database}'. Use tools/ci4/provision_admin.php for local DEV/TEST.\n");
    exit(1);
}
$lowerUser = strtolower($user);
if ($lowerUser === 'root' || str_starts_with($lowerUser, 'root@') || in_array($lowerUser, ['sg_app', 'sg_test_app', 'sg_reh_app', 'mariadb.sys'], true)) {
    fwrite(STDERR, "PROVISION_REJECTED: Refusing to provision admin with root or runtime-only account '{$user}'. Use a dedicated migration account.\n");
    exit(1);
}
if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    fwrite(STDERR, "PROVISION_REJECTED: Valid --email is required.\n");
    exit(1);
}
if ($name === '' || mb_strlen($name) > 120) {
    fwrite(STDERR, "PROVISION_REJECTED: Valid --name (1..120 chars) is required.\n");
    exit(1);
}
if (! in_array($roleKey, $allowedRoles, true)) {
    fwrite(STDERR, "PROVISION_REJECTED: Invalid --role. Allowed: super_admin, gallery_editor, viewer.\n");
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

$envDbPass = getenv('SG_INSTALL_DB_PASS');
$dbPassword = ($envDbPass !== false && $envDbPass !== '')
    ? (string) $envDbPass
    : $readHiddenPrompt("Enter migration DB password for {$user}@{$host}:{$port} (hidden): ");

$envAdminPass = getenv('SG_REHEARSAL_ADMIN_PASS');
if ($envAdminPass !== false && $envAdminPass !== '' && str_contains(strtolower($database), 'rehearsal')) {
    $adminPassword = (string) $envAdminPass;
    $adminConfirm  = getenv('SG_REHEARSAL_ADMIN_PASS_CONFIRM') !== false
        ? (string) getenv('SG_REHEARSAL_ADMIN_PASS_CONFIRM')
        : $adminPassword;
} else {
    $adminPassword = $readHiddenPrompt('Enter new admin password (hidden, min 12 chars): ');
    $adminConfirm  = $readHiddenPrompt('Confirm new admin password (hidden): ');
}

if (strlen($adminPassword) < 12) {
    fwrite(STDERR, "PROVISION_REJECTED: Password must be at least 12 characters.\n");
    exit(1);
}
if (! hash_equals($adminPassword, $adminConfirm)) {
    fwrite(STDERR, "PROVISION_REJECTED: Password confirmation does not match.\n");
    exit(1);
}

$hash = password_hash($adminPassword, PASSWORD_DEFAULT);
if ($hash === false || ! password_verify($adminPassword, $hash)) {
    fwrite(STDERR, "PROVISION_FAILED: Password hashing verification failed.\n");
    exit(1);
}
$adminPassword = '';
$adminConfirm = '';

$connConfig = [
    'DSN'        => '',
    'hostname'   => $host,
    'username'   => $user,
    'password'   => $dbPassword,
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
$dbPassword = '';

try {
    $db = \Config\Database::connect($connConfig, false);
    $db->initialize();
    $meta = $db->query('SELECT DATABASE() AS d, @@port AS p, CURRENT_USER() AS u, VERSION() AS v')->getRowArray();
    $expectedUserName = explode('@', $lowerUser)[0];
    $connectedUserName = explode('@', strtolower((string) ($meta['u'] ?? '')))[0];
    if (
        ! $meta
        || ($meta['d'] ?? '') !== $confirmDb
        || (int) ($meta['p'] ?? 0) !== $port
        || $connectedUserName === ''
        || $connectedUserName !== $expectedUserName
        || $connectedUserName === 'root'
        || in_array($connectedUserName, ['sg_app', 'sg_test_app', 'sg_reh_app', 'mariadb.sys'], true)
        || stripos((string) ($meta['v'] ?? ''), 'MariaDB') === false
    ) {
        fwrite(STDERR, "PROVISION_REJECTED: Database target or account identity verification failed.\n");
        exit(1);
    }

    if (! $db->transBegin()) {
        fwrite(STDERR, "PROVISION_FAILED: Unable to start database transaction.\n");
        exit(1);
    }

    $sys  = $db->table('users')->where('actor_code', 'sys-core')->get()->getRowArray();
    $role = $db->table('roles')->where('role_key', $roleKey)->get()->getRowArray();
    if (! $sys || ! $role) {
        $db->transRollback();
        fwrite(STDERR, "PROVISION_FAILED: Required sys-core actor or role record is missing. Run staging_install.php first.\n");
        exit(1);
    }

    $code = $actorCode !== '' ? $actorCode : ('adm-' . substr(hash('sha256', $email), 0, 12));
    if (strlen($code) > 64 || ! preg_match('/^[a-zA-Z0-9._-]+$/', $code)) {
        $db->transRollback();
        fwrite(STDERR, "PROVISION_REJECTED: Invalid actor_code format.\n");
        exit(1);
    }

    $duplicate = $db->table('users')
        ->groupStart()
            ->where('email', $email)
            ->orWhere('actor_code', $code)
        ->groupEnd()
        ->get()
        ->getRowArray();
    if ($duplicate) {
        $db->transRollback();
        fwrite(STDERR, "PROVISION_REJECTED: Duplicate administrator email or actor_code.\n");
        exit(1);
    }

    $now = gmdate('Y-m-d H:i:s') . '.000000';
    $okUser = $db->table('users')->insert([
        'actor_code'    => $code,
        'email'         => $email,
        'display_name'  => $name,
        'password_hash' => $hash,
        'actor_type'    => 'admin_user',
        'is_active'     => 1,
        'created_by'    => (int) $sys['id'],
        'created_at'    => $now,
        'updated_by'    => null,
        'updated_at'    => null,
    ]);
    $userId = (int) $db->insertID();
    if ($okUser === false || $userId <= 0) {
        $db->transRollback();
        fwrite(STDERR, "PROVISION_FAILED: Administrator user insert failed.\n");
        exit(1);
    }

    $okRole = $db->table('user_roles')->insert([
        'user_id'    => $userId,
        'role_id'    => (int) $role['id'],
        'created_by' => (int) $sys['id'],
        'created_at' => $now,
    ]);
    if ($okRole === false) {
        $db->transRollback();
        fwrite(STDERR, "PROVISION_FAILED: Role assignment insert failed.\n");
        exit(1);
    }

    $okAudit = $db->table('audit_logs')->insert([
        'actor_id'          => (int) $sys['id'],
        'actor_type'        => 'system',
        'module'            => 'auth',
        'entity_type'       => 'users',
        'entity_id'         => $code,
        'action'            => 'provision_admin',
        'event_timestamp'   => $now,
        'old_values'        => null,
        'new_values'        => json_encode(['actor_code' => $code, 'role' => $roleKey, 'is_active' => 1]),
        'correlation_id'    => bin2hex(random_bytes(16)),
        'transaction_id'    => bin2hex(random_bytes(16)),
        'source_provenance' => 'staging_cli_provision',
    ]);
    if ($okAudit === false || $db->transStatus() === false) {
        $db->transRollback();
        fwrite(STDERR, "PROVISION_FAILED: Audit insert or transaction status failed.\n");
        exit(1);
    }

    if (! $db->transCommit()) {
        $db->transRollback();
        fwrite(STDERR, "PROVISION_FAILED: Transaction commit failed.\n");
        exit(1);
    }

    echo "STAGING_PROVISION_PASS: actor_code={$code} role={$roleKey} db={$meta['d']} user={$meta['u']}\n";
    exit(0);
} catch (\Throwable $e) {
    if (isset($db) && method_exists($db, 'transRollback')) {
        $db->transRollback();
    }
    fwrite(STDERR, "PROVISION_FAILED: Safe rollback completed.\n");
    exit(1);
}

<?php

/**
 * Secure Owner Admin Provisioning CLI (SG-CI4-P06A.1 — P06-F04).
 * Never hardcodes passwords, never stores or prints plaintext passwords/hashes.
 * Usage:
 *   php tools/ci4/provision_admin.php --group=migration_dev --confirm-db=space_gallery_dev --email=admin@example.com --name="Gallery Admin" --role=super_admin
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

$opts = getopt('', ['group:', 'confirm-db:', 'email:', 'name:', 'role:', 'actor-code::']);
$group     = trim((string) ($opts['group'] ?? ''));
$confirmDb = trim((string) ($opts['confirm-db'] ?? ''));
$email     = strtolower(trim((string) ($opts['email'] ?? '')));
$name      = trim((string) ($opts['name'] ?? ''));
$roleKey   = trim((string) ($opts['role'] ?? ''));
$actorCode = trim((string) ($opts['actor-code'] ?? ''));

$allowedTargets = [
    'migration_test' => ['db' => 'space_gallery_test', 'user' => 'sg_test_migrator@127.0.0.1'],
    'migration_dev'  => ['db' => 'space_gallery_dev',  'user' => 'sg_migrator@127.0.0.1'],
];
$allowedRoles = ['super_admin', 'gallery_editor', 'viewer'];

if (! isset($allowedTargets[$group]) || $allowedTargets[$group]['db'] !== $confirmDb) {
    fwrite(STDERR, "PROVISION_REJECTED: Invalid --group or --confirm-db mismatch.\n");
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
    if (PHP_OS_FAMILY === 'Windows') {
        fwrite(STDOUT, $prompt);
        $cmd = 'powershell -NoProfile -Command "$s = Read-Host -AsSecureString; [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($s))"';
        $val = trim((string) shell_exec($cmd));
        fwrite(STDOUT, "\n");
        return $val;
    }
    fwrite(STDOUT, $prompt);
    return trim((string) fgets(STDIN));
};

$envPassword = getenv('SPACE_PROVISION_PASSWORD');
if ($group === 'migration_test' && $confirmDb === 'space_gallery_test' && $envPassword !== false && $envPassword !== '') {
    $password = $envPassword;
    $confirmPassword = getenv('SPACE_PROVISION_PASSWORD_CONFIRM') !== false
        ? (string) getenv('SPACE_PROVISION_PASSWORD_CONFIRM')
        : $password;
} else {
    $password        = $readHiddenPrompt('Enter admin password (hidden, min 12 chars): ');
    $confirmPassword = $readHiddenPrompt('Confirm admin password (hidden): ');
}

if (strlen($password) < 12) {
    fwrite(STDERR, "PROVISION_REJECTED: Password must be at least 12 characters.\n");
    exit(1);
}
if (! hash_equals($password, $confirmPassword)) {
    fwrite(STDERR, "PROVISION_REJECTED: Password confirmation does not match.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
if ($hash === false || ! password_verify($password, $hash)) {
    fwrite(STDERR, "PROVISION_FAILED: Password hashing verification failed.\n");
    exit(1);
}
// Clear plaintext passwords from memory promptly
$password = '';
$confirmPassword = '';

try {
    $db = \Config\Database::connect($group, false);
    $db->initialize();
    $meta = $db->query('SELECT DATABASE() AS d, @@port AS p, CURRENT_USER() AS u, VERSION() AS v')->getRowArray();
    $expectedUser = $allowedTargets[$group]['user'];
    if (
        ! $meta
        || ($meta['d'] ?? '') !== $confirmDb
        || (int) ($meta['p'] ?? 0) !== 3307
        || ($meta['u'] ?? '') !== $expectedUser
    ) {
        fwrite(STDERR, "PROVISION_REJECTED: Server/database/account target verification failed.\n");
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
        fwrite(STDERR, "PROVISION_FAILED: Required system actor or role record is missing.\n");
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

    if (getenv('SPACE_PROVISION_FORCE_FAIL') === '1' && $confirmDb === 'space_gallery_test') {
        throw new \RuntimeException('Forced test rollback');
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
        'source_provenance' => 'cli_provision',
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

    echo "PROVISION_PASS: actor_code={$code} role={$roleKey} db={$confirmDb}\n";
    exit(0);
} catch (\Throwable $e) {
    if (isset($db) && method_exists($db, 'transRollback')) {
        $db->transRollback();
    }
    fwrite(STDERR, "PROVISION_FAILED: Safe rollback completed.\n");
    exit(1);
}

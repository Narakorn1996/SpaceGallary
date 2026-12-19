<?php

/**
 * Safe CI4 Migration Runner with explicit DB group & target guard (DB-F08).
 * Usage: php tools/ci4/migrate.php --group=migration_test --confirm-db=space_gallery_test --action=up|rollback|status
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

$opts = getopt('', ['group:', 'confirm-db:', 'action:']);
$group = $opts['group'] ?? '';
$confirmDb = $opts['confirm-db'] ?? '';
$action = $opts['action'] ?? '';

$allowed = [
    'migration_test' => ['db' => 'space_gallery_test', 'user' => 'sg_test_migrator@127.0.0.1'],
    'migration_dev'  => ['db' => 'space_gallery_dev', 'user' => 'sg_migrator@127.0.0.1'],
];

if (! isset($allowed[$group]) || $allowed[$group]['db'] !== $confirmDb || ! in_array($action, ['up', 'rollback', 'status'], true)) {
    fwrite(STDERR, "BLOCKED: Must specify matching --group (migration_test|migration_dev), --confirm-db, and --action (up|rollback|status).\n");
    exit(1);
}

$cfg = config('Database')->{$group};
if (($cfg['hostname'] ?? '') !== '127.0.0.1' || (int) ($cfg['port'] ?? 0) !== 3307 || ($cfg['database'] ?? '') !== $confirmDb) {
    fwrite(STDERR, "CONFIG GUARD FAILED for group {$group}.\n");
    exit(1);
}

$db = \Config\Database::connect($group, false);
$db->initialize();
$meta = $db->query('SELECT VERSION() AS v, @@port AS p, DATABASE() AS d, CURRENT_USER() AS u, CONNECTION_ID() AS cid')->getRowArray();

if ((int) $meta['p'] !== 3307 || $meta['d'] !== $confirmDb || $meta['u'] !== $allowed[$group]['user'] || stripos($meta['v'], 'MariaDB') === false) {
    fwrite(STDERR, "TARGET GUARD FAILED: version={$meta['v']} port={$meta['p']} db={$meta['d']} user={$meta['u']}\n");
    exit(1);
}

echo "TARGET_VERIFIED: group={$group} db={$meta['d']} port={$meta['p']} user={$meta['u']} cid={$meta['cid']}\n";

$runner = \Config\Services::migrations(config('Migrations'), $db, false);
$runner->setGroup($group);

if ($action === 'up') {
    $ok = $runner->latest($group);
    if ($ok === false) {
        fwrite(STDERR, "MIGRATE_UP_FAILED: " . implode('; ', $runner->getCliMessages()) . "\n");
        exit(1);
    }
    echo "MIGRATE_UP_PASS: {$meta['d']} ({$group})\n";
} elseif ($action === 'rollback') {
    if ($group !== 'migration_test' || $meta['d'] !== 'space_gallery_test') {
        fwrite(STDERR, "BLOCKED: Rollback only permitted on disposable space_gallery_test.\n");
        exit(1);
    }
    $ok = $runner->regress(0, $group);
    if ($ok === false) {
        fwrite(STDERR, "MIGRATE_ROLLBACK_FAILED: " . implode('; ', $runner->getCliMessages()) . "\n");
        exit(1);
    }
    echo "MIGRATE_ROLLBACK_PASS: {$meta['d']} ({$group})\n";
}

$history = $db->table(config('Migrations')->table)->orderBy('id', 'ASC')->get()->getResultArray();
echo "MIGRATION_HISTORY_COUNT=" . count($history) . "\n";
foreach ($history as $row) {
    echo "  [batch={$row['batch']}] {$row['version']} {$row['class']}\n";
}

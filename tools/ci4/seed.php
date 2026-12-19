<?php

/**
 * Safe CI4 Seeder Runner with explicit DB group & target guard (DB-F08).
 * Usage: php tools/ci4/seed.php --group=migration_test --confirm-db=space_gallery_test --seeder=ArtistsSliceSeeder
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

$opts = getopt('', ['group:', 'confirm-db:', 'seeder:']);
$group = $opts['group'] ?? '';
$confirmDb = $opts['confirm-db'] ?? '';
$seederName = $opts['seeder'] ?? '';

$allowed = [
    'migration_test' => ['db' => 'space_gallery_test', 'user' => 'sg_test_migrator@127.0.0.1'],
    'migration_dev'  => ['db' => 'space_gallery_dev', 'user' => 'sg_migrator@127.0.0.1'],
];

if (! isset($allowed[$group]) || $allowed[$group]['db'] !== $confirmDb || $seederName === '') {
    fwrite(STDERR, "BLOCKED: Must specify matching --group (migration_test|migration_dev), --confirm-db, and --seeder.\n");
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

$seederClass = 'App\\Database\\Seeds\\' . $seederName;
if (! class_exists($seederClass)) {
    fwrite(STDERR, "Seeder not found: $seederClass\n");
    exit(1);
}

$seeder = new $seederClass(new \Config\Database(), $db);
$seeder->run();
echo "SEEDER_PASS: {$seederName} on {$meta['d']} ({$group})\n";

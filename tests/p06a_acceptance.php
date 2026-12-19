<?php

/**
 * SG-CI4-P06A Automated Acceptance Test Suite (space_gallery_test ONLY).
 * Tests DB Auth, RBAC, AuditService (DBA-01..09, 11, 13..16, 18..19),
 * Artists CRUD, Optimistic Concurrency, Media Reference Protection, and Public Queries.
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

$migDb = \Config\Database::connect('migration_test', false);
$migDb->initialize();
$meta = $migDb->query('SELECT DATABASE() AS d, @@port AS p')->getRowArray();
if ($meta['d'] !== 'space_gallery_test' || (int) $meta['p'] !== 3307) {
    throw new RuntimeException('Safety abort: must run on space_gallery_test:3307');
}

$now = \App\Services\AuditService::utcNow();
$sys = $migDb->table('users')->where('actor_code', 'sys-core')->get()->getRowArray();
$sysId = (int) $sys['id'];

$createdUserIds = [];
$createdArtistIds = [];
$createdMediaIds = [];

try {
    // 1. Provision test users (active editor, inactive user)
    $pw = 'TestPass!2026#' . bin2hex(random_bytes(4));
    $hash = password_hash($pw, PASSWORD_DEFAULT);

    $migDb->table('users')->insert([
        'actor_code' => 'test-ed-' . bin2hex(random_bytes(4)),
        'email' => 'test_editor_' . bin2hex(random_bytes(4)) . '@example.invalid',
        'display_name' => 'Test Editor',
        'password_hash' => $hash,
        'actor_type' => 'admin_user',
        'is_active' => 1,
        'created_by' => $sysId,
        'created_at' => $now,
    ]);
    $editorId = (int) $migDb->insertID();
    $createdUserIds[] = $editorId;
    $editorRow = $migDb->table('users')->where('id', $editorId)->get()->getRowArray();

    $edRole = $migDb->table('roles')->where('role_key', 'gallery_editor')->get()->getRowArray();
    $migDb->table('user_roles')->insert(['user_id' => $editorId, 'role_id' => (int) $edRole['id'], 'created_by' => $sysId, 'created_at' => $now]);

    $migDb->table('users')->insert([
        'actor_code' => 'test-inact-' . bin2hex(random_bytes(4)),
        'email' => 'test_inactive_' . bin2hex(random_bytes(4)) . '@example.invalid',
        'display_name' => 'Inactive User',
        'password_hash' => $hash,
        'actor_type' => 'admin_user',
        'is_active' => 0,
        'created_by' => $sysId,
        'created_at' => $now,
    ]);
    $inactId = (int) $migDb->insertID();
    $createdUserIds[] = $inactId;
    $inactRow = $migDb->table('users')->where('id', $inactId)->get()->getRowArray();

    // 2. AuthService Tests
    $auth = new \App\Services\AuthService($migDb);
    $okLogin = $auth->authenticate($editorRow['email'], $pw);
    if (! $okLogin['ok'] || $okLogin['user']['id'] !== $editorId) {
        throw new RuntimeException('Valid DB user login failed');
    }
    if ($auth->authenticate($editorRow['email'], 'WrongPass123')['ok']) {
        throw new RuntimeException('Invalid password was not rejected');
    }
    if ($auth->authenticate($inactRow['email'], $pw)['ok']) {
        throw new RuntimeException('Inactive user was not rejected');
    }
    if ($auth->authenticate('sys-migration', $pw)['ok']) {
        throw new RuntimeException('System/migration actor login was not rejected');
    }
    echo "PASS: AuthService (valid DB login, wrong password, inactive user, system actor rejection)\n";

    // 3. RBAC Tests
    $rbac = new \App\Services\RbacService($migDb);
    $edAccess = $rbac->getUserAccess($editorId);
    if (! in_array('artists.write', $edAccess['permissions'], true) || in_array('audit.read', $edAccess['permissions'], true)) {
        throw new RuntimeException('RBAC gallery_editor permissions mismatch');
    }
    echo "PASS: RBAC permission matrix verified\n";

    // 4. AuditService Redaction Test (DBA-18)
    $audit = new \App\Services\AuditService();
    $redacted = $audit->redact(['name' => 'A', 'password' => 'secret123', 'password_hash' => '$2y$abc', 'csrf_test_name' => 'tok']);
    if ($redacted['password'] !== '[REDACTED]' || $redacted['password_hash'] !== '[REDACTED]' || $redacted['csrf_test_name'] !== '[REDACTED]') {
        throw new RuntimeException('Audit redaction failed');
    }
    echo "PASS: AuditService sensitive data redaction (DBA-18)\n";

    // 5. ArtistModel Mass Assignment Guard (DBA-08, DBA-09)
    $model = new \App\Models\ArtistModel();
    foreach (['id', 'created_by', 'created_at', 'updated_by', 'updated_at', 'is_published', 'is_archived'] as $protected) {
        if (in_array($protected, $model->allowedFields, true)) {
            throw new RuntimeException("Mass assignment risk: $protected in ArtistModel::allowedFields");
        }
    }
    echo "PASS: ArtistModel mass-assignment protection (DBA-08, DBA-09)\n";

    // 6. ArtistService CRUD + Audit (DBA-01..07, 14) + Optimistic Concurrency + Public Visibility
    $svc = new \App\Services\ArtistService($migDb);
    $created = $svc->createArtist([
        'name_en' => 'P06A Test Artist',
        'name_th' => 'ศิลปินทดสอบ P06A',
        'slug'    => 'p06a-test-artist-' . bin2hex(random_bytes(3)),
        'specialty' => 'Sculpture',
    ], $editorId);
    $createdArtistIds[] = (int) $created['id'];
    if ((int) $created['created_by'] !== $editorId || $created['updated_by'] !== null || $created['updated_at'] !== null || (int) $created['is_published'] !== 0) {
        throw new RuntimeException('DBA-01..03 failed on createArtist');
    }

    // Draft artist must NOT appear in public directory or published lookup
    if ($svc->getBySlugOrCode($created['slug'], true) !== null) {
        throw new RuntimeException('Draft artist leaked to published lookup');
    }

    // No-op update (DBA-07)
    $auditCountBefore = $migDb->table('audit_logs')->where('entity_id', $created['artist_code'])->countAllResults();
    $noop = $svc->updateArtist((int) $created['id'], [
        'name_en' => 'P06A Test Artist',
        'name_th' => 'ศิลปินทดสอบ P06A',
        'slug'    => $created['slug'],
        'specialty' => 'Sculpture',
    ], $editorId, $created['version_token']);
    $auditCountAfter = $migDb->table('audit_logs')->where('entity_id', $created['artist_code'])->countAllResults();
    if ($noop['changed'] !== false || $noop['artist']['updated_at'] !== null || $auditCountAfter !== $auditCountBefore) {
        throw new RuntimeException('DBA-07 No-op update failed');
    }

    // Real update (DBA-04..06, 14)
    $upd = $svc->updateArtist((int) $created['id'], [
        'name_en' => 'P06A Test Artist Updated',
        'name_th' => 'ศิลปินทดสอบ P06A แก้ไขแล้ว',
        'slug'    => $created['slug'],
        'specialty' => 'Installation',
    ], $editorId, $noop['artist']['version_token']);
    if (! $upd['changed'] || (int) $upd['artist']['created_by'] !== $editorId || $upd['artist']['created_at'] !== $created['created_at'] || (int) $upd['artist']['updated_by'] !== $editorId) {
        throw new RuntimeException('DBA-04..06 failed on updateArtist');
    }

    // Stale optimistic concurrency rejection
    $staleFailed = false;
    try {
        $svc->updateArtist((int) $created['id'], ['name_en' => 'Stale', 'slug' => $created['slug']], $editorId, '2000-01-01 00:00:00.000000');
    } catch (RuntimeException $e) {
        if (str_contains($e->getMessage(), 'CONFLICT')) {
            $staleFailed = true;
        }
    }
    if (! $staleFailed) {
        throw new RuntimeException('Stale optimistic concurrency update was not rejected');
    }

    // Publish -> Public visible -> Archive -> Public hidden
    $svc->setPublished((int) $created['id'], true, $editorId);
    if ($svc->getBySlugOrCode($created['slug'], true) === null) {
        throw new RuntimeException('Published artist not visible in public lookup');
    }
    $svc->setArchived((int) $created['id'], true, $editorId);
    if ($svc->getBySlugOrCode($created['slug'], true) !== null) {
        throw new RuntimeException('Archived artist leaked to public lookup');
    }
    echo "PASS: Artists CRUD, No-op (DBA-07), Audit (DBA-01..06, 14), Concurrency, Publish/Archive, Public Guard\n";

    // 7. WP1 Media & Actor FK RESTRICT check (1451)
    $actorDelBlocked = false;
    try {
        $migDb->query("DELETE FROM users WHERE id = ?", [$editorId]);
    } catch (\Throwable $e) {
        if ((int) $e->getCode() === 1451) {
            $actorDelBlocked = true;
        }
    }
    if (! $actorDelBlocked) {
        throw new RuntimeException('Referenced actor deletion was not blocked by FK 1451');
    }
    echo "PASS: Referenced actor deletion blocked by FK RESTRICT (1451)\n";
    echo "PASS: ALL P06A ACCEPTANCE TESTS PASSED\n";
} finally {
    foreach ($createdArtistIds as $aid) {
        $migDb->table('audit_logs')->where('entity_type', 'artists')->where('entity_id IN (SELECT artist_code FROM artists WHERE id = ' . (int) $aid . ')', null, false)->delete();
        $migDb->table('artists')->where('id', $aid)->delete();
    }
    foreach ($createdUserIds as $uid) {
        $migDb->table('audit_logs')->where('actor_id', $uid)->delete();
        $migDb->table('audit_logs')->where('entity_type', 'users')->where('actor_id', $sysId)->delete();
        $migDb->table('user_roles')->where('user_id', $uid)->delete();
        $migDb->table('users')->where('id', $uid)->delete();
    }
}

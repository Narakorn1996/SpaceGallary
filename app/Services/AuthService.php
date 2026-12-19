<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;

/**
 * Database-backed Authentication Service (SG-CI4-P06A).
 * Authenticates strictly against `users` (actor_type='admin_user', is_active=1).
 * Fail-closed on DB errors; never falls back to .env credentials.
 */
class AuthService
{
    private ConnectionInterface $db;
    private AuditService $audit;
    private RbacService $rbac;

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->audit = new AuditService();
        $this->rbac = new RbacService($this->db);
    }

    /**
     * @return array{ok: bool, user?: array<string, mixed>, error?: string}
     */
    public function authenticate(string $identifier, string $password): array
    {
        $identifier = trim($identifier);
        if ($identifier === '' || $password === '') {
            return ['ok' => false, 'error' => 'Invalid credentials'];
        }

        try {
            $user = $this->db->table('users')
                ->groupStart()
                    ->where('email', $identifier)
                    ->orWhere('actor_code', $identifier)
                ->groupEnd()
                ->get()
                ->getRowArray();

            if (! $user
                || ($user['actor_type'] ?? '') !== 'admin_user'
                || (int) ($user['is_active'] ?? 0) !== 1
                || empty($user['password_hash'])
                || ! password_verify($password, (string) $user['password_hash'])) {
                $this->logAuthEvent(
                    $user ? (int) $user['id'] : null,
                    $user['actor_type'] ?? 'anonymous_public',
                    $user['actor_code'] ?? $identifier,
                    'auth_fail',
                    ['reason' => 'rejected']
                );
                return ['ok' => false, 'error' => 'Invalid credentials'];
            }

            $access = $this->rbac->getUserAccess((int) $user['id']);
            $this->logAuthEvent(
                (int) $user['id'],
                'admin_user',
                (string) $user['actor_code'],
                'auth_login',
                ['roles' => $access['roles']]
            );

            return [
                'ok'   => true,
                'user' => [
                    'id'           => (int) $user['id'],
                    'actor_code'   => (string) $user['actor_code'],
                    'display_name' => (string) $user['display_name'],
                    'roles'        => $access['roles'],
                    'permissions'  => $access['permissions'],
                ],
            ];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Authentication unavailable'];
        }
    }

    /**
     * @param array<string, mixed> $meta
     */
    private function logAuthEvent(?int $actorId, string $actorType, string $entityId, string $action, array $meta): void
    {
        try {
            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => $actorType,
                'module'      => 'auth',
                'entity_type' => 'users',
                'entity_id'   => substr($entityId, 0, 64),
                'action'      => $action,
                'new_values'  => $meta,
            ]);
        } catch (\Throwable $e) {
            // Do not crash login on non-mutating auth log failure if runtime DB lacks grants
        }
    }
}

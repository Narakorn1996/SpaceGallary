<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;

/**
 * Role-Based Access Control Service (SG-CI4-P06A).
 */
class RbacService
{
    private ConnectionInterface $db;

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * @return array{roles: list<string>, permissions: list<string>}
     */
    public function getUserAccess(int $userId): array
    {
        $rolesRows = $this->db->table('user_roles ur')
            ->select('r.role_key')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('ur.user_id', $userId)
            ->get()
            ->getResultArray();
        $roles = array_values(array_unique(array_column($rolesRows, 'role_key')));

        $permRows = $this->db->table('user_roles ur')
            ->select('p.permission_key')
            ->join('role_permissions rp', 'rp.role_id = ur.role_id')
            ->join('permissions p', 'p.id = rp.permission_id')
            ->where('ur.user_id', $userId)
            ->get()
            ->getResultArray();
        $permissions = array_values(array_unique(array_column($permRows, 'permission_key')));

        return ['roles' => $roles, 'permissions' => $permissions];
    }

    public function hasPermission(int $userId, string $permission): bool
    {
        if ($userId <= 0 || $permission === '') {
            return false;
        }
        $user = $this->db->table('users')
            ->select('id, actor_type, is_active')
            ->where('id', $userId)
            ->get()
            ->getRowArray();
        if (! $user || ($user['actor_type'] ?? '') !== 'admin_user' || (int) ($user['is_active'] ?? 0) !== 1) {
            return false;
        }
        $access = $this->getUserAccess($userId);

        return in_array($permission, $access['permissions'], true);
    }

    public static function sessionHasPermission(string $permission): bool
    {
        if (session('admin') !== true || (int) session('admin_user_id') <= 0) {
            return false;
        }
        $perms = session('admin_permissions');
        if (! is_array($perms)) {
            return false;
        }

        return in_array($permission, $perms, true);
    }
}

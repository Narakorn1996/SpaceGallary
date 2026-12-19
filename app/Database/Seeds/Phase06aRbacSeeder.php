<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Phase 06A RBAC Seeder: Adds artists.publish and artists.archive permissions
 * and maps super_admin, gallery_editor, and viewer roles idempotently.
 */
class Phase06aRbacSeeder extends Seeder
{
    public function run(): void
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start Phase06aRbacSeeder transaction');
        }

        try {
            $actor = $this->db->table('users')->where('actor_code', 'sys-migration')->get()->getRowArray();
            if (! $actor) {
                throw new \RuntimeException('Missing sys-migration actor');
            }
            $actorId = (int) $actor['id'];
            $now = gmdate('Y-m-d H:i:s') . '.000000';

            $newPerms = [
                'artists.publish' => 'Publish or unpublish artist profiles',
                'artists.archive' => 'Archive or restore artist profiles',
            ];
            foreach ($newPerms as $key => $desc) {
                if (! $this->db->table('permissions')->where('permission_key', $key)->get()->getRowArray()) {
                    if ($this->db->table('permissions')->insert([
                        'permission_key' => $key,
                        'description'    => $desc,
                        'created_by'     => $actorId,
                        'created_at'     => $now,
                        'updated_by'     => null,
                        'updated_at'     => null,
                    ]) === false) {
                        throw new \RuntimeException("Failed to insert permission: $key");
                    }
                }
            }

            $roles = [];
            foreach ($this->db->table('roles')->get()->getResultArray() as $r) {
                $roles[$r['role_key']] = (int) $r['id'];
            }
            $perms = [];
            foreach ($this->db->table('permissions')->get()->getResultArray() as $p) {
                $perms[$p['permission_key']] = (int) $p['id'];
            }

            $matrix = [
                'super_admin'    => ['artists.read', 'artists.write', 'artists.publish', 'artists.archive', 'media.write', 'audit.read'],
                'gallery_editor' => ['artists.read', 'artists.write', 'artists.publish', 'artists.archive', 'media.write'],
                'viewer'         => ['artists.read'],
            ];

            foreach ($matrix as $roleKey => $permKeys) {
                if (! isset($roles[$roleKey])) {
                    continue;
                }
                $roleId = $roles[$roleKey];
                foreach ($permKeys as $pKey) {
                    if (! isset($perms[$pKey])) {
                        continue;
                    }
                    $permId = $perms[$pKey];
                    $exists = $this->db->table('role_permissions')
                        ->where(['role_id' => $roleId, 'permission_id' => $permId])
                        ->get()->getRowArray();
                    if (! $exists) {
                        if ($this->db->table('role_permissions')->insert([
                            'role_id'       => $roleId,
                            'permission_id' => $permId,
                            'created_by'    => $actorId,
                            'created_at'    => $now,
                        ]) === false) {
                            throw new \RuntimeException("Failed to link $roleKey -> $pKey");
                        }
                    }
                }
            }

            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit Phase06aRbacSeeder');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

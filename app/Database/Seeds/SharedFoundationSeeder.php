<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SharedFoundationSeeder extends Seeder
{
    public function run(): void
    {
        $now = gmdate('Y-m-d H:i:s') . '.000000';
        $ownsTx = ($this->db->transDepth === 0);

        if ($ownsTx && ! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start SharedFoundationSeeder transaction');
        }

        try {
            $sysMigrationId = $this->ensureActor('sys-migration', 'System Migration Runner', 'migration', $now);
            $this->ensureActor('sys-core', 'System Core Process', 'system', $now, $sysMigrationId);

            $roles = [
                'super_admin'    => 'Super Administrator',
                'gallery_editor' => 'Gallery Editor',
                'viewer'         => 'Read-Only Viewer',
            ];
            $roleIds = [];
            foreach ($roles as $key => $name) {
                $existing = $this->db->table('roles')->where('role_key', $key)->get()->getRowArray();
                if ($existing) {
                    $roleIds[$key] = (int) $existing['id'];
                    continue;
                }
                $ok = $this->db->table('roles')->insert([
                    'role_key'   => $key,
                    'role_name'  => $name,
                    'created_by' => $sysMigrationId,
                    'created_at' => $now,
                    'updated_by' => null,
                    'updated_at' => null,
                ]);
                if ($ok === false) {
                    throw new \RuntimeException("Failed to insert role: $key");
                }
                $roleIds[$key] = (int) $this->db->insertID();
            }

            $permissions = [
                'artists.read'  => 'View artists in Back Office',
                'artists.write' => 'Create and update artist profiles',
                'media.write'   => 'Upload and manage media assets',
                'audit.read'    => 'View redacted central audit logs',
            ];
            foreach ($permissions as $permKey => $desc) {
                $existing = $this->db->table('permissions')->where('permission_key', $permKey)->get()->getRowArray();
                if ($existing) {
                    $permId = (int) $existing['id'];
                } else {
                    $ok = $this->db->table('permissions')->insert([
                        'permission_key' => $permKey,
                        'description'    => $desc,
                        'created_by'     => $sysMigrationId,
                        'created_at'     => $now,
                        'updated_by'     => null,
                        'updated_at'     => null,
                    ]);
                    if ($ok === false) {
                        throw new \RuntimeException("Failed to insert permission: $permKey");
                    }
                    $permId = (int) $this->db->insertID();
                }

                $link = $this->db->table('role_permissions')
                    ->where(['role_id' => $roleIds['super_admin'], 'permission_id' => $permId])
                    ->get()->getRowArray();
                if (! $link) {
                    $ok = $this->db->table('role_permissions')->insert([
                        'role_id'       => $roleIds['super_admin'],
                        'permission_id' => $permId,
                        'created_by'    => $sysMigrationId,
                        'created_at'    => $now,
                    ]);
                    if ($ok === false) {
                        throw new \RuntimeException("Failed to link permission: $permKey");
                    }
                }
            }

            if ($ownsTx) {
                if ($this->db->transStatus() === false) {
                    $this->db->transRollback();
                    throw new \RuntimeException('Transaction status failed in SharedFoundationSeeder');
                }
                if (! $this->db->transCommit()) {
                    $this->db->transRollback();
                    throw new \RuntimeException('Failed to commit SharedFoundationSeeder transaction');
                }
            }
        } catch (\Throwable $e) {
            if ($ownsTx) {
                $this->db->transRollback();
            }
            throw $e;
        }
    }

    private function ensureActor(string $code, string $name, string $type, string $now, ?int $createdBy = null): int
    {
        $existing = $this->db->table('users')->where('actor_code', $code)->get()->getRowArray();
        if ($existing) {
            return (int) $existing['id'];
        }
        $ok = $this->db->table('users')->insert([
            'actor_code'    => $code,
            'email'         => null,
            'display_name'  => $name,
            'password_hash' => null,
            'actor_type'    => $type,
            'is_active'     => 1,
            'created_by'    => $createdBy,
            'created_at'    => $now,
            'updated_by'    => null,
            'updated_at'    => null,
        ]);
        if ($ok === false) {
            throw new \RuntimeException("Failed to insert actor: $code");
        }

        return (int) $this->db->insertID();
    }
}

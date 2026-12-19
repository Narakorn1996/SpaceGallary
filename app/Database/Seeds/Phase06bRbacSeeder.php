<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Phase 06B RBAC Seeder: Adds P0 module permissions (Artworks, Exhibitions,
 * Spaces, Content, Journal, Settings) and maps roles idempotently.
 */
class Phase06bRbacSeeder extends Seeder
{
    public function run(): void
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start Phase06bRbacSeeder transaction');
        }

        try {
            $actor = $this->db->table('users')->where('actor_code', 'sys-migration')->get()->getRowArray();
            if (! $actor) {
                throw new \RuntimeException('Missing sys-migration actor');
            }
            $actorId = (int) $actor['id'];
            $now = gmdate('Y-m-d H:i:s') . '.000000';

            $newPerms = [
                'artworks.read'       => 'View artworks in Back Office',
                'artworks.write'      => 'Create and edit artworks',
                'artworks.publish'    => 'Publish or unpublish artworks',
                'exhibitions.read'    => 'View exhibitions in Back Office',
                'exhibitions.write'   => 'Create and edit exhibitions',
                'exhibitions.publish' => 'Publish or unpublish exhibitions',
                'spaces.read'         => 'View spaces in Back Office',
                'spaces.write'        => 'Create and edit spaces',
                'content.read'        => 'View content sections in Back Office',
                'content.write'       => 'Create and edit content sections',
                'journal.read'        => 'View journal articles in Back Office',
                'journal.write'       => 'Create and edit journal articles',
                'journal.publish'     => 'Publish or unpublish journal articles',
                'settings.read'       => 'View website settings',
                'settings.write'      => 'Modify website settings',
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

            $allP06b = array_keys($newPerms);
            $editorP06b = [
                'artworks.read', 'artworks.write', 'artworks.publish',
                'exhibitions.read', 'exhibitions.write', 'exhibitions.publish',
                'spaces.read', 'spaces.write',
                'content.read', 'content.write',
                'journal.read', 'journal.write', 'journal.publish',
                'settings.read',
            ];
            $viewerP06b = [
                'artworks.read', 'exhibitions.read', 'spaces.read',
                'content.read', 'journal.read', 'settings.read',
            ];

            $matrix = [
                'super_admin'    => $allP06b,
                'gallery_editor' => $editorP06b,
                'viewer'         => $viewerP06b,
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
                throw new \RuntimeException('Failed to commit Phase06bRbacSeeder');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

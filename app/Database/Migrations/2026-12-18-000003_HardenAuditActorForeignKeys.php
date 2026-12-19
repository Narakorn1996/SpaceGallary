<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * DB-F12: Enforce immutable actor references (ON UPDATE RESTRICT) across all
 * Shared Foundation and Artists Slice audit/actor foreign keys.
 */
class HardenAuditActorForeignKeys extends Migration
{
    /**
     * @var list<array{table: string, fk: string, col: string, onDelete: string}>
     */
    private array $actorFks = [
        ['table' => 'users', 'fk' => 'fk_users_created_by', 'col' => 'created_by', 'onDelete' => 'SET NULL'],
        ['table' => 'users', 'fk' => 'fk_users_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
        ['table' => 'roles', 'fk' => 'fk_roles_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'roles', 'fk' => 'fk_roles_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
        ['table' => 'permissions', 'fk' => 'fk_permissions_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'permissions', 'fk' => 'fk_permissions_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
        ['table' => 'role_permissions', 'fk' => 'fk_rp_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'user_roles', 'fk' => 'fk_ur_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'media_assets', 'fk' => 'fk_media_uploaded_by', 'col' => 'uploaded_by', 'onDelete' => 'SET NULL'],
        ['table' => 'media_assets', 'fk' => 'fk_media_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'media_assets', 'fk' => 'fk_media_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
        ['table' => 'audit_logs', 'fk' => 'fk_audit_actor', 'col' => 'actor_id', 'onDelete' => 'SET NULL'],
        ['table' => 'migration_provenance', 'fk' => 'fk_mig_imported_by', 'col' => 'imported_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'artists', 'fk' => 'fk_artists_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'artists', 'fk' => 'fk_artists_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
        ['table' => 'artist_education', 'fk' => 'fk_art_edu_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'artist_education', 'fk' => 'fk_art_edu_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
        ['table' => 'artist_exhibitions', 'fk' => 'fk_art_exh_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'artist_exhibitions', 'fk' => 'fk_art_exh_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
        ['table' => 'artist_gallery_images', 'fk' => 'fk_art_gal_created_by', 'col' => 'created_by', 'onDelete' => 'RESTRICT'],
        ['table' => 'artist_gallery_images', 'fk' => 'fk_art_gal_updated_by', 'col' => 'updated_by', 'onDelete' => 'SET NULL'],
    ];

    public function up(): void
    {
        foreach ($this->actorFks as $item) {
            $t = $item['table'];
            $fk = $item['fk'];
            $col = $item['col'];
            $onDelete = $item['onDelete'];

            $this->db->query("ALTER TABLE `{$t}` DROP FOREIGN KEY `{$fk}`");
            $this->db->query(
                "ALTER TABLE `{$t}` ADD CONSTRAINT `{$fk}` FOREIGN KEY (`{$col}`) REFERENCES `users` (`id`) ON DELETE {$onDelete} ON UPDATE RESTRICT"
            );
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->actorFks) as $item) {
            $t = $item['table'];
            $fk = $item['fk'];
            $col = $item['col'];
            $onDelete = $item['onDelete'];

            $this->db->query("ALTER TABLE `{$t}` DROP FOREIGN KEY `{$fk}`");
            $this->db->query(
                "ALTER TABLE `{$t}` ADD CONSTRAINT `{$fk}` FOREIGN KEY (`{$col}`) REFERENCES `users` (`id`) ON DELETE {$onDelete} ON UPDATE CASCADE"
            );
        }
    }
}

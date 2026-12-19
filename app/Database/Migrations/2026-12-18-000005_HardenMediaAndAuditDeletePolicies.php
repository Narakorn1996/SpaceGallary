<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * WP1 (DB-F12 & Media Safety): Enforce ON DELETE RESTRICT ON UPDATE RESTRICT
 * on fk_artists_portrait and all nullable Actor FKs so referenced actors/media
 * cannot be hard-deleted or nullified in audit history.
 */
class HardenMediaAndAuditDeletePolicies extends Migration
{
    /**
     * @var list<array{table: string, fk: string, col: string, refTable: string}>
     */
    private array $fks = [
        ['table' => 'artists', 'fk' => 'fk_artists_portrait', 'col' => 'portrait_media_id', 'refTable' => 'media_assets'],
        ['table' => 'users', 'fk' => 'fk_users_created_by', 'col' => 'created_by', 'refTable' => 'users'],
        ['table' => 'users', 'fk' => 'fk_users_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'roles', 'fk' => 'fk_roles_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'permissions', 'fk' => 'fk_permissions_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'media_assets', 'fk' => 'fk_media_uploaded_by', 'col' => 'uploaded_by', 'refTable' => 'users'],
        ['table' => 'media_assets', 'fk' => 'fk_media_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'audit_logs', 'fk' => 'fk_audit_actor', 'col' => 'actor_id', 'refTable' => 'users'],
        ['table' => 'artists', 'fk' => 'fk_artists_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'artist_education', 'fk' => 'fk_art_edu_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'artist_exhibitions', 'fk' => 'fk_art_exh_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'artist_gallery_images', 'fk' => 'fk_art_gal_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'artist_videos', 'fk' => 'fk_art_vid_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'artist_social_links', 'fk' => 'fk_art_soc_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'artworks', 'fk' => 'fk_artworks_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'artwork_images', 'fk' => 'fk_aw_img_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'exhibitions', 'fk' => 'fk_exh_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'journal_articles', 'fk' => 'fk_jrn_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'journal_images', 'fk' => 'fk_jrn_img_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'spaces', 'fk' => 'fk_spaces_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'website_content_sections', 'fk' => 'fk_wcs_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
        ['table' => 'website_settings', 'fk' => 'fk_ws_updated_by', 'col' => 'updated_by', 'refTable' => 'users'],
    ];

    public function up(): void
    {
        foreach ($this->fks as $item) {
            $t = $item['table'];
            $fk = $item['fk'];
            $col = $item['col'];
            $ref = $item['refTable'];
            $this->db->query("ALTER TABLE `{$t}` DROP FOREIGN KEY `{$fk}`");
            $this->db->query(
                "ALTER TABLE `{$t}` ADD CONSTRAINT `{$fk}` FOREIGN KEY (`{$col}`) REFERENCES `{$ref}` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT"
            );
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->fks) as $item) {
            $t = $item['table'];
            $fk = $item['fk'];
            $col = $item['col'];
            $ref = $item['refTable'];
            $this->db->query("ALTER TABLE `{$t}` DROP FOREIGN KEY `{$fk}`");
            $this->db->query(
                "ALTER TABLE `{$t}` ADD CONSTRAINT `{$fk}` FOREIGN KEY (`{$col}`) REFERENCES `{$ref}` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT"
            );
        }
    }
}

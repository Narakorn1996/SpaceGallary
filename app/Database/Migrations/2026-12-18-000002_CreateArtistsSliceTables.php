<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateArtistsSliceTables extends Migration
{
    private const TABLE_ATTRS = [
        'ENGINE'          => 'InnoDB',
        'DEFAULT CHARSET' => 'utf8mb4',
        'COLLATE'         => 'utf8mb4_unicode_ci',
    ];

    public function up(): void
    {
        // 1. artists
        $this->forge->addField([
            'id'                    => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artist_code'           => ['type' => 'VARCHAR', 'constraint' => 64],
            'slug'                  => ['type' => 'VARCHAR', 'constraint' => 120],
            'name_en'               => ['type' => 'VARCHAR', 'constraint' => 160],
            'name_th'               => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'alias'                 => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'specialty'             => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'nationality'           => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'based_in'              => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'artistic_style'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'short_bio_en'          => ['type' => 'TEXT', 'null' => true],
            'short_bio_th'          => ['type' => 'TEXT', 'null' => true],
            'bio_en'                => ['type' => 'MEDIUMTEXT', 'null' => true],
            'bio_th'                => ['type' => 'MEDIUMTEXT', 'null' => true],
            'statement_en'          => ['type' => 'MEDIUMTEXT', 'null' => true],
            'statement_th'          => ['type' => 'MEDIUMTEXT', 'null' => true],
            'portrait_media_id'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'portrait_alt_en'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'portrait_alt_th'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'portrait_credit'       => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'is_published'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'show_in_shop'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_featured'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_archived'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_demo_sample'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'display_order'         => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'legacy_updated_at_raw' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'created_by'            => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'            => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'            => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('artist_code', 'uq_artists_code');
        $this->forge->addUniqueKey('slug', 'uq_artists_slug');
        $this->forge->addKey(['is_published', 'is_archived', 'display_order'], false, false, 'idx_artists_pub_order');
        $this->forge->addKey('portrait_media_id', false, false, 'idx_artists_portrait');
        $this->forge->addForeignKey('portrait_media_id', 'media_assets', 'id', 'CASCADE', 'SET NULL', 'fk_artists_portrait');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_artists_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_artists_updated_by');
        $this->forge->createTable('artists', true, self::TABLE_ATTRS);

        // 2. artist_education
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artist_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'entry_code'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'year_period'   => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'degree'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'institution'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'country'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('entry_code', 'uq_art_edu_code');
        $this->forge->addKey('artist_id', false, false, 'idx_art_edu_artist');
        $this->forge->addForeignKey('artist_id', 'artists', 'id', 'CASCADE', 'CASCADE', 'fk_art_edu_artist');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_art_edu_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_art_edu_updated_by');
        $this->forge->createTable('artist_education', true, self::TABLE_ATTRS);

        // 3. artist_exhibitions (Artist historical exhibition records — distinct from gallery exhibitions)
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artist_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'entry_code'      => ['type' => 'VARCHAR', 'constraint' => 64],
            'year_label'      => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'exhibition_type' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'venue'           => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'city_country'    => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'external_url'    => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'display_order'   => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'      => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'      => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'      => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('entry_code', 'uq_art_exh_code');
        $this->forge->addKey('artist_id', false, false, 'idx_art_exh_artist');
        $this->forge->addForeignKey('artist_id', 'artists', 'id', 'CASCADE', 'CASCADE', 'fk_art_exh_artist');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_art_exh_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_art_exh_updated_by');
        $this->forge->createTable('artist_exhibitions', true, self::TABLE_ATTRS);

        // 4. artist_gallery_images
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artist_id'         => ['type' => 'BIGINT', 'unsigned' => true],
            'media_id'          => ['type' => 'BIGINT', 'unsigned' => true],
            'gallery_item_code' => ['type' => 'VARCHAR', 'constraint' => 64],
            'caption_en'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'caption_th'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'alt_text'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'credit'            => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'display_order'     => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'is_published'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'        => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'        => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('gallery_item_code', 'uq_art_gal_code');
        $this->forge->addUniqueKey(['artist_id', 'media_id'], 'uq_art_gal_media');
        $this->forge->addForeignKey('artist_id', 'artists', 'id', 'CASCADE', 'CASCADE', 'fk_art_gal_artist');
        $this->forge->addForeignKey('media_id', 'media_assets', 'id', 'CASCADE', 'RESTRICT', 'fk_art_gal_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_art_gal_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_art_gal_updated_by');
        $this->forge->createTable('artist_gallery_images', true, self::TABLE_ATTRS);
    }

    public function down(): void
    {
        $this->forge->dropTable('artist_gallery_images', true);
        $this->forge->dropTable('artist_exhibitions', true);
        $this->forge->dropTable('artist_education', true);
        $this->forge->dropTable('artists', true);
    }
}

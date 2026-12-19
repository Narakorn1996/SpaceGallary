<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Phase 05B: P0 Production Tables (Remaining Artists, Artworks, Exhibitions,
 * Journal, Spaces, Content Management, and Website Settings).
 */
class CreatePhase05bP0Tables extends Migration
{
    private const TABLE_ATTRS = [
        'ENGINE'          => 'InnoDB',
        'DEFAULT CHARSET' => 'utf8mb4',
        'COLLATE'         => 'utf8mb4_unicode_ci',
    ];

    public function up(): void
    {
        // 1. artist_videos
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artist_id'         => ['type' => 'BIGINT', 'unsigned' => true],
            'video_code'        => ['type' => 'VARCHAR', 'constraint' => 64],
            'provider'          => ['type' => 'ENUM', 'constraint' => ['youtube', 'vimeo']],
            'external_video_id' => ['type' => 'VARCHAR', 'constraint' => 64],
            'source_url'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'embed_url'         => ['type' => 'VARCHAR', 'constraint' => 500],
            'title_en'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'title_th'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'description_en'    => ['type' => 'TEXT', 'null' => true],
            'description_th'    => ['type' => 'TEXT', 'null' => true],
            'display_order'     => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'is_published'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'        => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'        => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('video_code', 'uq_art_vid_code');
        $this->forge->addKey('artist_id', false, false, 'idx_art_vid_artist');
        $this->forge->addForeignKey('artist_id', 'artists', 'id', 'CASCADE', 'CASCADE', 'fk_art_vid_artist');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_art_vid_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_art_vid_updated_by');
        $this->forge->createTable('artist_videos', true, self::TABLE_ATTRS);

        // 2. artist_social_links
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artist_id'  => ['type' => 'BIGINT', 'unsigned' => true],
            'platform'   => ['type' => 'ENUM', 'constraint' => ['website', 'instagram', 'facebook']],
            'url'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'created_by' => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['artist_id', 'platform'], 'uq_art_soc_platform');
        $this->forge->addForeignKey('artist_id', 'artists', 'id', 'CASCADE', 'CASCADE', 'fk_art_soc_artist');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_art_soc_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_art_soc_updated_by');
        $this->forge->createTable('artist_social_links', true, self::TABLE_ATTRS);

        // 3. artworks
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artwork_code'   => ['type' => 'VARCHAR', 'constraint' => 64],
            'artist_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'title_en'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'title_th'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'series_theme'   => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'medium_tech'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'dimensions'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'year_label'     => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'description_en' => ['type' => 'TEXT', 'null' => true],
            'description_th' => ['type' => 'TEXT', 'null' => true],
            'price_usd'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'currency'       => ['type' => 'CHAR', 'constraint' => 3, 'default' => 'USD'],
            'is_price_tbc'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'status'         => ['type' => 'ENUM', 'constraint' => ['available', 'reserved', 'sold'], 'default' => 'available'],
            'main_media_id'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'video_url'      => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'video_title'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_published'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'show_in_shop'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_demo_sample' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'display_order'  => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'     => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'     => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('artwork_code', 'uq_artworks_code');
        $this->forge->addKey('artist_id', false, false, 'idx_artworks_artist');
        $this->forge->addKey(['is_published', 'show_in_shop', 'status'], false, false, 'idx_artworks_pub_status');
        $this->forge->addForeignKey('artist_id', 'artists', 'id', 'RESTRICT', 'RESTRICT', 'fk_artworks_artist');
        $this->forge->addForeignKey('main_media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_artworks_main_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_artworks_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_artworks_updated_by');
        $this->forge->createTable('artworks', true, self::TABLE_ATTRS);

        // 4. artwork_images
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artwork_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'media_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'image_code'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'role'          => ['type' => 'ENUM', 'constraint' => ['main', 'additional'], 'default' => 'additional'],
            'caption_en'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'caption_th'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'is_published'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('image_code', 'uq_artwork_img_code');
        $this->forge->addUniqueKey(['artwork_id', 'media_id'], 'uq_artwork_img_media');
        $this->forge->addForeignKey('artwork_id', 'artworks', 'id', 'RESTRICT', 'CASCADE', 'fk_aw_img_artwork');
        $this->forge->addForeignKey('media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_aw_img_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_aw_img_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_aw_img_updated_by');
        $this->forge->createTable('artwork_images', true, self::TABLE_ATTRS);

        // 5. exhibitions
        $this->forge->addField([
            'id'                   => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'exhibition_code'      => ['type' => 'VARCHAR', 'constraint' => 64],
            'slug'                 => ['type' => 'VARCHAR', 'constraint' => 120],
            'title_en'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'title_th'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'lead_artist_id'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'venue'                => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'date_range_label'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'start_date'           => ['type' => 'DATE', 'null' => true],
            'end_date'             => ['type' => 'DATE', 'null' => true],
            'description_en'       => ['type' => 'MEDIUMTEXT', 'null' => true],
            'description_th'       => ['type' => 'MEDIUMTEXT', 'null' => true],
            'cover_media_id'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'is_published'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'currently_exhibiting' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'display_order'        => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'           => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'           => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'           => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('exhibition_code', 'uq_exhibitions_code');
        $this->forge->addUniqueKey('slug', 'uq_exhibitions_slug');
        $this->forge->addForeignKey('lead_artist_id', 'artists', 'id', 'RESTRICT', 'SET NULL', 'fk_exh_lead_artist');
        $this->forge->addForeignKey('cover_media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_exh_cover_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_exh_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_exh_updated_by');
        $this->forge->createTable('exhibitions', true, self::TABLE_ATTRS);

        // 6. exhibition_artworks (Immutable junction table)
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'exhibition_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'artwork_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['exhibition_id', 'artwork_id'], 'uq_exh_artwork');
        $this->forge->addForeignKey('exhibition_id', 'exhibitions', 'id', 'RESTRICT', 'CASCADE', 'fk_ea_exhibition');
        $this->forge->addForeignKey('artwork_id', 'artworks', 'id', 'RESTRICT', 'CASCADE', 'fk_ea_artwork');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_ea_created_by');
        $this->forge->createTable('exhibition_artworks', true, self::TABLE_ATTRS);

        // 7. journal_articles
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'article_code'   => ['type' => 'VARCHAR', 'constraint' => 64],
            'slug'           => ['type' => 'VARCHAR', 'constraint' => 140],
            'pillar'         => ['type' => 'VARCHAR', 'constraint' => 64],
            'title_en'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'title_th'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'excerpt_en'     => ['type' => 'TEXT', 'null' => true],
            'excerpt_th'     => ['type' => 'TEXT', 'null' => true],
            'content_en'     => ['type' => 'MEDIUMTEXT', 'null' => true],
            'content_th'     => ['type' => 'MEDIUMTEXT', 'null' => true],
            'cover_media_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'og_media_id'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'video_url'      => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'video_title'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['draft', 'published', 'archived'], 'default' => 'draft'],
            'is_featured'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'display_order'  => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'published_at'   => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            'created_by'     => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'     => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('article_code', 'uq_journal_code');
        $this->forge->addUniqueKey('slug', 'uq_journal_slug');
        $this->forge->addKey(['status', 'display_order'], false, false, 'idx_journal_status_order');
        $this->forge->addForeignKey('cover_media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_jrn_cover_media');
        $this->forge->addForeignKey('og_media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_jrn_og_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_jrn_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_jrn_updated_by');
        $this->forge->createTable('journal_articles', true, self::TABLE_ATTRS);

        // 8. journal_images
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'article_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'media_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'image_code'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'caption_en'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'caption_th'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'is_published'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('image_code', 'uq_jrn_img_code');
        $this->forge->addUniqueKey(['article_id', 'media_id'], 'uq_jrn_img_media');
        $this->forge->addForeignKey('article_id', 'journal_articles', 'id', 'RESTRICT', 'CASCADE', 'fk_jrn_img_article');
        $this->forge->addForeignKey('media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_jrn_img_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_jrn_img_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_jrn_img_updated_by');
        $this->forge->createTable('journal_images', true, self::TABLE_ATTRS);

        // 9. spaces
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'space_code'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'space_no'      => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
            'slug'          => ['type' => 'VARCHAR', 'constraint' => 80],
            'name_en'       => ['type' => 'VARCHAR', 'constraint' => 160],
            'name_th'       => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'theme'         => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'short_desc_en' => ['type' => 'TEXT', 'null' => true],
            'short_desc_th' => ['type' => 'TEXT', 'null' => true],
            'full_desc_en'  => ['type' => 'MEDIUMTEXT', 'null' => true],
            'full_desc_th'  => ['type' => 'MEDIUMTEXT', 'null' => true],
            'location'      => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'address'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'opening_hours' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'contact_phone' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'contact_email' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'line_handle'   => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'hero_media_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'is_open'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'        => ['type' => 'ENUM', 'constraint' => ['draft', 'published'], 'default' => 'draft'],
            'is_default'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('space_code', 'uq_spaces_code');
        $this->forge->addUniqueKey('slug', 'uq_spaces_slug');
        $this->forge->addForeignKey('hero_media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_spaces_hero_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_spaces_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_spaces_updated_by');
        $this->forge->createTable('spaces', true, self::TABLE_ATTRS);

        // 10. space_media (Immutable junction table)
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'space_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'media_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['space_id', 'media_id'], 'uq_space_media');
        $this->forge->addForeignKey('space_id', 'spaces', 'id', 'RESTRICT', 'CASCADE', 'fk_sm_space');
        $this->forge->addForeignKey('media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_sm_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_sm_created_by');
        $this->forge->createTable('space_media', true, self::TABLE_ATTRS);

        // 11. website_content_sections
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'section_code'  => ['type' => 'VARCHAR', 'constraint' => 64],
            'section_key'   => ['type' => 'VARCHAR', 'constraint' => 64],
            'page_key'      => ['type' => 'VARCHAR', 'constraint' => 32],
            'label'         => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => true],
            'eyebrow_en'    => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'eyebrow_th'    => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'title_en'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'title_th'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'body_en'       => ['type' => 'MEDIUMTEXT', 'null' => true],
            'body_th'       => ['type' => 'MEDIUMTEXT', 'null' => true],
            'hero_media_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'status'        => ['type' => 'ENUM', 'constraint' => ['draft', 'published'], 'default' => 'draft'],
            'is_default'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('section_code', 'uq_wcs_code');
        $this->forge->addUniqueKey('section_key', 'uq_wcs_key');
        $this->forge->addForeignKey('hero_media_id', 'media_assets', 'id', 'RESTRICT', 'RESTRICT', 'fk_wcs_hero_media');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_wcs_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_wcs_updated_by');
        $this->forge->createTable('website_content_sections', true, self::TABLE_ATTRS);

        // 12. website_settings
        $this->forge->addField([
            'setting_key'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'setting_json'   => ['type' => 'LONGTEXT'],
            'config_version' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'     => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'     => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('setting_key', true);
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_ws_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'SET NULL', 'fk_ws_updated_by');
        $this->forge->createTable('website_settings', true, self::TABLE_ATTRS);
    }

    public function down(): void
    {
        $this->forge->dropTable('website_settings', true);
        $this->forge->dropTable('website_content_sections', true);
        $this->forge->dropTable('space_media', true);
        $this->forge->dropTable('spaces', true);
        $this->forge->dropTable('journal_images', true);
        $this->forge->dropTable('journal_articles', true);
        $this->forge->dropTable('exhibition_artworks', true);
        $this->forge->dropTable('exhibitions', true);
        $this->forge->dropTable('artwork_images', true);
        $this->forge->dropTable('artworks', true);
        $this->forge->dropTable('artist_social_links', true);
        $this->forge->dropTable('artist_videos', true);
    }
}

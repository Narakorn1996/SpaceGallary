<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Forward-only migration: Add Batch B #8 parity columns to journal_articles
 * (author_name, artist_id FK, exhibition_id FK, cover_alt, image_credit,
 *  video_desc, social_caption, seo_title, og_title, meta_description, og_description).
 * Compatible with MariaDB 10.6.28+ and 11.4.14.
 */
class AddParityColumnsToJournalArticles extends Migration
{
    public function up(): void
    {
        $columns = [
            'author_name'      => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true, 'after' => 'title_th'],
            'artist_id'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true, 'after' => 'author_name'],
            'exhibition_id'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true, 'after' => 'artist_id'],
            'cover_alt'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'cover_media_id'],
            'image_credit'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'cover_alt'],
            'video_desc'       => ['type' => 'TEXT', 'null' => true, 'after' => 'video_title'],
            'social_caption'   => ['type' => 'TEXT', 'null' => true, 'after' => 'video_desc'],
            'seo_title'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'social_caption'],
            'og_title'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'seo_title'],
            'meta_description' => ['type' => 'TEXT', 'null' => true, 'after' => 'og_title'],
            'og_description'   => ['type' => 'TEXT', 'null' => true, 'after' => 'meta_description'],
        ];

        $toAdd = [];
        foreach ($columns as $name => $def) {
            if (! $this->db->fieldExists($name, 'journal_articles')) {
                $toAdd[$name] = $def;
            }
        }
        if ($toAdd !== []) {
            $this->forge->addColumn('journal_articles', $toAdd);
        }

        if ($this->db->fieldExists('artist_id', 'journal_articles') && ! $this->hasForeignKey('journal_articles', 'fk_jrn_artist_id')) {
            $this->db->query('ALTER TABLE `journal_articles` ADD INDEX `idx_jrn_artist_id` (`artist_id`)');
            $this->db->query('ALTER TABLE `journal_articles` ADD CONSTRAINT `fk_jrn_artist_id` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT');
        }
        if ($this->db->fieldExists('exhibition_id', 'journal_articles') && ! $this->hasForeignKey('journal_articles', 'fk_jrn_exhibition_id')) {
            $this->db->query('ALTER TABLE `journal_articles` ADD INDEX `idx_jrn_exhibition_id` (`exhibition_id`)');
            $this->db->query('ALTER TABLE `journal_articles` ADD CONSTRAINT `fk_jrn_exhibition_id` FOREIGN KEY (`exhibition_id`) REFERENCES `exhibitions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT');
        }
    }

    public function down(): void
    {
        if ($this->hasForeignKey('journal_articles', 'fk_jrn_exhibition_id')) {
            $this->db->query('ALTER TABLE `journal_articles` DROP FOREIGN KEY `fk_jrn_exhibition_id`');
            $this->db->query('ALTER TABLE `journal_articles` DROP INDEX `idx_jrn_exhibition_id`');
        }
        if ($this->hasForeignKey('journal_articles', 'fk_jrn_artist_id')) {
            $this->db->query('ALTER TABLE `journal_articles` DROP FOREIGN KEY `fk_jrn_artist_id`');
            $this->db->query('ALTER TABLE `journal_articles` DROP INDEX `idx_jrn_artist_id`');
        }

        foreach ([
            'og_description', 'meta_description', 'og_title', 'seo_title',
            'social_caption', 'video_desc', 'image_credit', 'cover_alt',
            'exhibition_id', 'artist_id', 'author_name',
        ] as $col) {
            if ($this->db->fieldExists($col, 'journal_articles')) {
                $this->forge->dropColumn('journal_articles', $col);
            }
        }
    }

    private function hasForeignKey(string $table, string $constraintName): bool
    {
        $row = $this->db->query(
            'SELECT COUNT(*) AS c FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = \'FOREIGN KEY\'',
            [$table, $constraintName]
        )->getRowArray();

        return ((int) ($row['c'] ?? 0)) > 0;
    }
}

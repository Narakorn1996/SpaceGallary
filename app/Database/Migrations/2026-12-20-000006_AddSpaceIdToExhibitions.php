<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Forward-only migration: Add nullable space_id FK (-> spaces.id) to exhibitions
 * to support Batch B #6 (manage-exhibitions.html) Space selector parity.
 * Compatible with MariaDB 10.6.28+ and 11.4.14.
 */
class AddSpaceIdToExhibitions extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('space_id', 'exhibitions')) {
            $this->forge->addColumn('exhibitions', [
                'space_id' => [
                    'type'       => 'BIGINT',
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'lead_artist_id',
                ],
            ]);
            $this->db->query(
                'ALTER TABLE `exhibitions` ADD INDEX `idx_exhibitions_space_id` (`space_id`)'
            );
            $this->db->query(
                'ALTER TABLE `exhibitions` ADD CONSTRAINT `fk_exhibitions_space_id` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT'
            );
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('space_id', 'exhibitions')) {
            $this->db->query('ALTER TABLE `exhibitions` DROP FOREIGN KEY `fk_exhibitions_space_id`');
            $this->db->query('ALTER TABLE `exhibitions` DROP INDEX `idx_exhibitions_space_id`');
            $this->forge->dropColumn('exhibitions', 'space_id');
        }
    }
}

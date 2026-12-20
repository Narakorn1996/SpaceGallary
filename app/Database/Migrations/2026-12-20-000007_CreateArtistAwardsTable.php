<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Forward-only migration: Create artist_awards table for Batch B #7
 * (artist-form.html Awards & Recognition section parity).
 * Compatible with MariaDB 10.6.28+ and 11.4.14.
 */
class CreateArtistAwardsTable extends Migration
{
    private const TABLE_ATTRS = [
        'ENGINE'  => 'InnoDB',
        'CHARSET' => 'utf8mb4',
        'COLLATE' => 'utf8mb4_unicode_ci',
    ];

    public function up(): void
    {
        if ($this->db->tableExists('artist_awards')) {
            return;
        }

        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'artist_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'award_code'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'year_label'    => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'organization'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'display_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('award_code', 'uq_artist_awards_code');
        $this->forge->addKey(['artist_id', 'display_order'], false, false, 'idx_artist_awards_order');
        $this->forge->addForeignKey('artist_id', 'artists', 'id', 'RESTRICT', 'RESTRICT', 'fk_artist_awards_artist');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_artist_awards_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_artist_awards_updated_by');
        $this->forge->createTable('artist_awards', true, self::TABLE_ATTRS);
    }

    public function down(): void
    {
        $this->forge->dropTable('artist_awards', true);
    }
}

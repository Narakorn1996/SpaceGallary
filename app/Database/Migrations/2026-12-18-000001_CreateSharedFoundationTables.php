<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSharedFoundationTables extends Migration
{
    private const TABLE_ATTRS = [
        'ENGINE'          => 'InnoDB',
        'DEFAULT CHARSET' => 'utf8mb4',
        'COLLATE'         => 'utf8mb4_unicode_ci',
    ];

    public function up(): void
    {
        // 1. users (Server-side Back Office & System Actor Master — strictly separate from customers)
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'actor_code'    => ['type' => 'VARCHAR', 'constraint' => 64],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'display_name'  => ['type' => 'VARCHAR', 'constraint' => 160],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'actor_type'    => ['type' => 'ENUM', 'constraint' => ['admin_user', 'system', 'import', 'migration'], 'default' => 'admin_user'],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('actor_code', 'uq_users_actor_code');
        $this->forge->addUniqueKey('email', 'uq_users_email');
        $this->forge->addKey('actor_type', false, false, 'idx_users_type');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_users_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_users_updated_by');
        $this->forge->createTable('users', true, self::TABLE_ATTRS);

        // 2. roles
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'role_key'   => ['type' => 'VARCHAR', 'constraint' => 64],
            'role_name'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_by' => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('role_key', 'uq_roles_key');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_roles_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_roles_updated_by');
        $this->forge->createTable('roles', true, self::TABLE_ATTRS);

        // 3. permissions (Mutable RBAC registry — includes all 4 audit fields per DB-F03)
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'permission_key' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by'     => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'     => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('permission_key', 'uq_permissions_key');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_permissions_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_permissions_updated_by');
        $this->forge->createTable('permissions', true, self::TABLE_ATTRS);

        // 4. role_permissions (Technical junction — append/delete only)
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'role_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'permission_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['role_id', 'permission_id'], 'uq_role_perm');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE', 'fk_rp_role');
        $this->forge->addForeignKey('permission_id', 'permissions', 'id', 'CASCADE', 'CASCADE', 'fk_rp_perm');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_rp_created_by');
        $this->forge->createTable('role_permissions', true, self::TABLE_ATTRS);

        // 5. user_roles (Technical junction — append/delete only)
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'role_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_by' => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'constraint' => 6],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'role_id'], 'uq_user_role');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE', 'fk_ur_user');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE', 'fk_ur_role');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_ur_created_by');
        $this->forge->createTable('user_roles', true, self::TABLE_ATTRS);

        // 6. media_assets (Shared Media Registry — Private-by-default server storage)
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'media_uid'         => ['type' => 'VARCHAR', 'constraint' => 64],
            'storage_driver'    => ['type' => 'VARCHAR', 'constraint' => 32, 'default' => 'local_private'],
            'storage_key'       => ['type' => 'VARCHAR', 'constraint' => 500],
            'original_filename' => ['type' => 'VARCHAR', 'constraint' => 255],
            'mime_type'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'byte_size'         => ['type' => 'BIGINT', 'unsigned' => true],
            'sha256_hash'       => ['type' => 'CHAR', 'constraint' => 64],
            'visibility'        => ['type' => 'ENUM', 'constraint' => ['private', 'public'], 'default' => 'private'],
            'uploaded_by'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'created_by'        => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'        => ['type' => 'DATETIME', 'constraint' => 6],
            'updated_by'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('media_uid', 'uq_media_uid');
        $this->forge->addUniqueKey('storage_key', 'uq_media_storage_key');
        $this->forge->addKey('sha256_hash', false, false, 'idx_media_sha256');
        $this->forge->addKey('visibility', false, false, 'idx_media_visibility');
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_media_uploaded_by');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_media_created_by');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_media_updated_by');
        $this->forge->createTable('media_assets', true, self::TABLE_ATTRS);

        // 7. audit_logs (Append-only Central Audit Log)
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'actor_id'          => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'actor_type'        => ['type' => 'VARCHAR', 'constraint' => 32],
            'module'            => ['type' => 'VARCHAR', 'constraint' => 64],
            'entity_type'       => ['type' => 'VARCHAR', 'constraint' => 64],
            'entity_id'         => ['type' => 'VARCHAR', 'constraint' => 64],
            'action'            => ['type' => 'VARCHAR', 'constraint' => 40],
            'event_timestamp'   => ['type' => 'DATETIME', 'constraint' => 6],
            'old_values'        => ['type' => 'LONGTEXT', 'null' => true],
            'new_values'        => ['type' => 'LONGTEXT', 'null' => true],
            'correlation_id'    => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'transaction_id'    => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'source_provenance' => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => 'ci4_app'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('actor_id', false, false, 'idx_audit_actor');
        $this->forge->addKey('actor_type', false, false, 'idx_audit_actor_type');
        $this->forge->addKey(['module', 'entity_type', 'entity_id'], false, false, 'idx_audit_module_entity');
        $this->forge->addKey('event_timestamp', false, false, 'idx_audit_ts');
        $this->forge->addKey('correlation_id', false, false, 'idx_audit_corr');
        $this->forge->addForeignKey('actor_id', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_audit_actor');
        $this->forge->createTable('audit_logs', true, self::TABLE_ATTRS);

        // 8. migration_provenance (Append-only Legacy ID & Import Provenance)
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'batch_uid'     => ['type' => 'VARCHAR', 'constraint' => 64],
            'source_system' => ['type' => 'VARCHAR', 'constraint' => 64],
            'entity_type'   => ['type' => 'VARCHAR', 'constraint' => 64],
            'legacy_id'     => ['type' => 'VARCHAR', 'constraint' => 120],
            'target_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'imported_at'   => ['type' => 'DATETIME', 'constraint' => 6],
            'imported_by'   => ['type' => 'BIGINT', 'unsigned' => true],
            'metadata_note' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('batch_uid', false, false, 'idx_mig_batch');
        $this->forge->addUniqueKey(['source_system', 'entity_type', 'legacy_id'], 'uq_mig_source_entity');
        $this->forge->addForeignKey('imported_by', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_mig_imported_by');
        $this->forge->createTable('migration_provenance', true, self::TABLE_ATTRS);
    }

    public function down(): void
    {
        $this->forge->dropTable('migration_provenance', true);
        $this->forge->dropTable('audit_logs', true);
        $this->forge->dropTable('media_assets', true);
        $this->forge->dropTable('user_roles', true);
        $this->forge->dropTable('role_permissions', true);
        $this->forge->dropTable('permissions', true);
        $this->forge->dropTable('roles', true);
        $this->forge->dropTable('users', true);
    }
}

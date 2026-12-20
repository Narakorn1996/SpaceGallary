<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Forward-only Phase 05C / P1 migration: Create Customer Master & PDPA Consent tables
 * (customers, customer_aliases, customer_contact_identifiers, customer_notes,
 *  newsletter_subscriptions, consent_events, customer_merge_history).
 * Compatible with MariaDB 10.6.28+ and 11.4.14.
 */
class CreateCustomerMasterTables extends Migration
{
    private const TABLE_ATTRS = [
        'ENGINE'  => 'InnoDB',
        'CHARSET' => 'utf8mb4',
        'COLLATE' => 'utf8mb4_unicode_ci',
    ];

    public function up(): void
    {
        // 1. customers
        if (! $this->db->tableExists('customers')) {
            $this->forge->addField([
                'id'                       => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'customer_code'            => ['type' => 'VARCHAR', 'constraint' => 64],
                'display_name'             => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
                'customer_type'            => ['type' => 'ENUM', 'constraint' => ['Individual', 'Organization', 'Unknown'], 'default' => 'Individual'],
                'first_name'               => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'last_name'                => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'email'                    => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
                'email_normalized'         => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
                'phone'                    => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
                'phone_normalized'         => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
                'country'                  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'city'                     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'preferred_channel'        => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
                'manual_tags_json'         => ['type' => 'TEXT', 'null' => true],
                'status'                   => ['type' => 'ENUM', 'constraint' => ['Active', 'Provisional', 'Archived', 'Merged'], 'default' => 'Active'],
                'merged_into_customer_id'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'marketing_consent_status' => ['type' => 'ENUM', 'constraint' => ['Granted', 'Not Given', 'Withdrawn', 'Legacy / Unverified'], 'default' => 'Not Given'],
                'last_activity_at'         => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
                'revision'                 => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'created_by'               => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'               => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'               => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'               => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('customer_code', 'uq_customers_code');
            $this->forge->addKey('email_normalized', false, false, 'idx_customers_email_norm');
            $this->forge->addKey('phone_normalized', false, false, 'idx_customers_phone_norm');
            $this->forge->addKey('status', false, false, 'idx_customers_status');
            $this->forge->addForeignKey('merged_into_customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_customers_merged_into');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_customers_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_customers_updated_by');
            $this->forge->createTable('customers', true, self::TABLE_ATTRS);
        }

        // 2. customer_aliases
        if (! $this->db->tableExists('customer_aliases')) {
            $this->forge->addField([
                'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'customer_id'   => ['type' => 'BIGINT', 'unsigned' => true],
                'alias_type'    => ['type' => 'ENUM', 'constraint' => ['name', 'legacy_id', 'email', 'phone'], 'default' => 'name'],
                'alias_value'   => ['type' => 'VARCHAR', 'constraint' => 190],
                'source_system' => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => 'back_office'],
                'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'    => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'    => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['customer_id', 'alias_type'], false, false, 'idx_cust_aliases_lookup');
            $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_aliases_customer');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_aliases_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_aliases_updated_by');
            $this->forge->createTable('customer_aliases', true, self::TABLE_ATTRS);
        }

        // 3. customer_contact_identifiers
        if (! $this->db->tableExists('customer_contact_identifiers')) {
            $this->forge->addField([
                'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'customer_id'      => ['type' => 'BIGINT', 'unsigned' => true],
                'identifier_type'  => ['type' => 'ENUM', 'constraint' => ['email', 'phone', 'line', 'whatsapp']],
                'raw_value'        => ['type' => 'VARCHAR', 'constraint' => 190],
                'normalized_value' => ['type' => 'VARCHAR', 'constraint' => 190],
                'is_primary'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'is_verified'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_by'       => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'       => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'       => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['customer_id', 'identifier_type', 'normalized_value'], 'uq_cust_contact_ident');
            $this->forge->addKey(['identifier_type', 'normalized_value'], false, false, 'idx_cust_contact_norm');
            $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_contact_customer');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_contact_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_contact_updated_by');
            $this->forge->createTable('customer_contact_identifiers', true, self::TABLE_ATTRS);
        }

        // 4. customer_notes
        if (! $this->db->tableExists('customer_notes')) {
            $this->forge->addField([
                'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'customer_id' => ['type' => 'BIGINT', 'unsigned' => true],
                'note_code'   => ['type' => 'VARCHAR', 'constraint' => 64],
                'note_type'   => ['type' => 'ENUM', 'constraint' => ['note', 'activity', 'consent', 'merge'], 'default' => 'note'],
                'note_body'   => ['type' => 'TEXT'],
                'created_by'  => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'  => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'  => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('note_code', 'uq_cust_notes_code');
            $this->forge->addKey(['customer_id', 'created_at'], false, false, 'idx_cust_notes_lookup');
            $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_notes_customer');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_notes_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_cust_notes_updated_by');
            $this->forge->createTable('customer_notes', true, self::TABLE_ATTRS);
        }

        // 5. newsletter_subscriptions
        if (! $this->db->tableExists('newsletter_subscriptions')) {
            $this->forge->addField([
                'id'                  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'customer_id'         => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'email'               => ['type' => 'VARCHAR', 'constraint' => 190],
                'email_normalized'    => ['type' => 'VARCHAR', 'constraint' => 190],
                'subscription_status' => ['type' => 'ENUM', 'constraint' => ['Subscribed', 'Unsubscribed', 'Pending'], 'default' => 'Pending'],
                'consent_status'      => ['type' => 'ENUM', 'constraint' => ['Granted', 'Not Given', 'Withdrawn', 'Legacy / Unverified'], 'default' => 'Legacy / Unverified'],
                'consent_source'      => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'subscribed_at'       => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
                'unsubscribed_at'     => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
                'created_by'          => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'          => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'          => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'          => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('email_normalized', 'uq_newsletter_email_norm');
            $this->forge->addKey('customer_id', false, false, 'idx_newsletter_customer');
            $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_newsletter_customer');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_newsletter_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_newsletter_updated_by');
            $this->forge->createTable('newsletter_subscriptions', true, self::TABLE_ATTRS);
        }

        // 6. consent_events (append-only PDPA consent ledger)
        if (! $this->db->tableExists('consent_events')) {
            $this->forge->addField([
                'id'              => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'event_code'      => ['type' => 'VARCHAR', 'constraint' => 64],
                'customer_id'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'subscription_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'channel'         => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => 'newsletter'],
                'consent_status'  => ['type' => 'ENUM', 'constraint' => ['Granted', 'Not Given', 'Withdrawn', 'Legacy / Unverified']],
                'consent_source'  => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'back_office'],
                'policy_version'  => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
                'evidence_note'   => ['type' => 'TEXT', 'null' => true],
                'recorded_by'     => ['type' => 'BIGINT', 'unsigned' => true],
                'recorded_at'     => ['type' => 'DATETIME', 'constraint' => 6],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('event_code', 'uq_consent_events_code');
            $this->forge->addKey(['customer_id', 'recorded_at'], false, false, 'idx_consent_events_cust');
            $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_consent_customer');
            $this->forge->addForeignKey('subscription_id', 'newsletter_subscriptions', 'id', 'RESTRICT', 'RESTRICT', 'fk_consent_subscription');
            $this->forge->addForeignKey('recorded_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_consent_recorded_by');
            $this->forge->createTable('consent_events', true, self::TABLE_ATTRS);
        }

        // 7. customer_merge_history (append-only merge audit trail)
        if (! $this->db->tableExists('customer_merge_history')) {
            $this->forge->addField([
                'id'                 => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'merge_code'         => ['type' => 'VARCHAR', 'constraint' => 64],
                'source_customer_id' => ['type' => 'BIGINT', 'unsigned' => true],
                'target_customer_id' => ['type' => 'BIGINT', 'unsigned' => true],
                'reason'             => ['type' => 'VARCHAR', 'constraint' => 255],
                'consent_resolution' => ['type' => 'VARCHAR', 'constraint' => 64],
                'snapshot_json'      => ['type' => 'MEDIUMTEXT', 'null' => true],
                'merged_by'          => ['type' => 'BIGINT', 'unsigned' => true],
                'merged_at'          => ['type' => 'DATETIME', 'constraint' => 6],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('merge_code', 'uq_cust_merge_code');
            $this->forge->addKey(['source_customer_id', 'target_customer_id'], false, false, 'idx_cust_merge_pair');
            $this->forge->addForeignKey('source_customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_merge_source_customer');
            $this->forge->addForeignKey('target_customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_merge_target_customer');
            $this->forge->addForeignKey('merged_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_merge_by_user');
            $this->forge->createTable('customer_merge_history', true, self::TABLE_ATTRS);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('customer_merge_history', true);
        $this->forge->dropTable('consent_events', true);
        $this->forge->dropTable('newsletter_subscriptions', true);
        $this->forge->dropTable('customer_notes', true);
        $this->forge->dropTable('customer_contact_identifiers', true);
        $this->forge->dropTable('customer_aliases', true);
        $this->forge->dropTable('customers', true);
    }
}

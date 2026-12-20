<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Forward-only Phase 05C / P1 migration: Create Enquiries, Orders, Reservations,
 * Order Status History (append-only), and Manual Payment Records (append-only ledger).
 * Compatible with MariaDB 10.6.28+ and 11.4.14.
 */
class CreateOrdersAndPaymentsTables extends Migration
{
    private const TABLE_ATTRS = [
        'ENGINE'  => 'InnoDB',
        'CHARSET' => 'utf8mb4',
        'COLLATE' => 'utf8mb4_unicode_ci',
    ];

    public function up(): void
    {
        // 1. enquiries
        if (! $this->db->tableExists('enquiries')) {
            $this->forge->addField([
                'id'                     => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'enquiry_code'           => ['type' => 'VARCHAR', 'constraint' => 64],
                'customer_id'            => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'artwork_id'             => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'contact_name'           => ['type' => 'VARCHAR', 'constraint' => 190],
                'contact_email'          => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
                'contact_phone'          => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
                'contact_channel'        => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
                'artwork_title_snapshot' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'message'                => ['type' => 'TEXT', 'null' => true],
                'enquiry_status'         => ['type' => 'ENUM', 'constraint' => ['New', 'Contacted', 'Quoted', 'Converted', 'Closed'], 'default' => 'New'],
                'quoted_amount_cents'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'quoted_currency'        => ['type' => 'CHAR', 'constraint' => 3, 'default' => 'USD'],
                'quote_notes'            => ['type' => 'TEXT', 'null' => true],
                'quoted_at'              => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
                'converted_order_id'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'internal_notes'         => ['type' => 'TEXT', 'null' => true],
                'created_by'             => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'             => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'             => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'             => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('enquiry_code', 'uq_enquiries_code');
            $this->forge->addKey('enquiry_status', false, false, 'idx_enquiries_status');
            $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_enq_customer');
            $this->forge->addForeignKey('artwork_id', 'artworks', 'id', 'RESTRICT', 'RESTRICT', 'fk_enq_artwork');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_enq_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_enq_updated_by');
            $this->forge->createTable('enquiries', true, self::TABLE_ATTRS);
        }

        // 2. orders
        if (! $this->db->tableExists('orders')) {
            $this->forge->addField([
                'id'                 => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'order_code'         => ['type' => 'VARCHAR', 'constraint' => 64],
                'source_type'        => ['type' => 'ENUM', 'constraint' => ['enquiry', 'direct', 'manual'], 'default' => 'manual'],
                'enquiry_id'         => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'customer_id'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'buyer_name'         => ['type' => 'VARCHAR', 'constraint' => 190],
                'buyer_email'        => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
                'buyer_phone'        => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
                'currency'           => ['type' => 'CHAR', 'constraint' => 3, 'default' => 'USD'],
                'total_cents'        => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0],
                'paid_cents'         => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0],
                'refunded_cents'     => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0],
                'order_status'       => ['type' => 'ENUM', 'constraint' => ['Pending', 'Confirmed', 'Completed', 'Cancelled'], 'default' => 'Pending'],
                'payment_status'     => ['type' => 'ENUM', 'constraint' => ['Unpaid', 'Partial', 'Paid', 'Refunded'], 'default' => 'Unpaid'],
                'fulfillment_status' => ['type' => 'ENUM', 'constraint' => ['Not Started', 'Preparing', 'Shipped', 'Delivered', 'Collected'], 'default' => 'Not Started'],
                'sale_confirmed'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'tracking_ref'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'notes'              => ['type' => 'TEXT', 'null' => true],
                'revision'           => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'created_by'         => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'         => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'         => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'         => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('order_code', 'uq_orders_code');
            $this->forge->addKey('order_status', false, false, 'idx_orders_status');
            $this->forge->addForeignKey('enquiry_id', 'enquiries', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_enquiry');
            $this->forge->addForeignKey('customer_id', 'customers', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_customer');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_updated_by');
            $this->forge->createTable('orders', true, self::TABLE_ATTRS);
        }

        // 3. order_items
        if (! $this->db->tableExists('order_items')) {
            $this->forge->addField([
                'id'                     => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'order_id'               => ['type' => 'BIGINT', 'unsigned' => true],
                'artwork_id'             => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'artwork_code_snapshot'  => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
                'artwork_title_snapshot' => ['type' => 'VARCHAR', 'constraint' => 255],
                'quantity'               => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'unit_price_cents'       => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0],
                'line_total_cents'       => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0],
                'created_by'             => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'             => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'             => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'             => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('order_id', false, false, 'idx_ord_items_order');
            $this->forge->addForeignKey('order_id', 'orders', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_items_order');
            $this->forge->addForeignKey('artwork_id', 'artworks', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_items_artwork');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_items_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_items_updated_by');
            $this->forge->createTable('order_items', true, self::TABLE_ATTRS);
        }

        // 4. order_status_history (append-only)
        if (! $this->db->tableExists('order_status_history')) {
            $this->forge->addField([
                'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'order_id'   => ['type' => 'BIGINT', 'unsigned' => true],
                'field_name' => ['type' => 'VARCHAR', 'constraint' => 32],
                'old_status' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
                'new_status' => ['type' => 'VARCHAR', 'constraint' => 64],
                'note'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'changed_by' => ['type' => 'BIGINT', 'unsigned' => true],
                'changed_at' => ['type' => 'DATETIME', 'constraint' => 6],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['order_id', 'changed_at'], false, false, 'idx_ord_hist_lookup');
            $this->forge->addForeignKey('order_id', 'orders', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_hist_order');
            $this->forge->addForeignKey('changed_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_ord_hist_user');
            $this->forge->createTable('order_status_history', true, self::TABLE_ATTRS);
        }

        // 5. artwork_reservations
        if (! $this->db->tableExists('artwork_reservations')) {
            $this->forge->addField([
                'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'reservation_code' => ['type' => 'VARCHAR', 'constraint' => 64],
                'order_id'         => ['type' => 'BIGINT', 'unsigned' => true],
                'artwork_id'       => ['type' => 'BIGINT', 'unsigned' => true],
                'status'           => ['type' => 'ENUM', 'constraint' => ['Active', 'ConvertedToSold', 'Released', 'Expired'], 'default' => 'Active'],
                'reserved_until'   => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
                'created_by'       => ['type' => 'BIGINT', 'unsigned' => true],
                'created_at'       => ['type' => 'DATETIME', 'constraint' => 6],
                'updated_by'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                'updated_at'       => ['type' => 'DATETIME', 'constraint' => 6, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('reservation_code', 'uq_art_res_code');
            $this->forge->addKey(['artwork_id', 'status'], false, false, 'idx_art_res_artwork');
            $this->forge->addForeignKey('order_id', 'orders', 'id', 'RESTRICT', 'RESTRICT', 'fk_art_res_order');
            $this->forge->addForeignKey('artwork_id', 'artworks', 'id', 'RESTRICT', 'RESTRICT', 'fk_art_res_artwork');
            $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_art_res_created_by');
            $this->forge->addForeignKey('updated_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_art_res_updated_by');
            $this->forge->createTable('artwork_reservations', true, self::TABLE_ATTRS);
        }

        // 6. payment_records (immutable append-only manual ledger)
        if (! $this->db->tableExists('payment_records')) {
            $this->forge->addField([
                'id'                  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'payment_code'        => ['type' => 'VARCHAR', 'constraint' => 64],
                'order_id'            => ['type' => 'BIGINT', 'unsigned' => true],
                'record_type'         => ['type' => 'ENUM', 'constraint' => ['Payment', 'Refund']],
                'payment_method'      => ['type' => 'VARCHAR', 'constraint' => 64],
                'currency'            => ['type' => 'CHAR', 'constraint' => 3, 'default' => 'USD'],
                'amount_cents'        => ['type' => 'BIGINT', 'unsigned' => true],
                'reference_no'        => ['type' => 'VARCHAR', 'constraint' => 120],
                'verification_status' => ['type' => 'ENUM', 'constraint' => ['Recorded', 'Verified', 'Flagged'], 'default' => 'Recorded'],
                'payment_date'        => ['type' => 'DATE'],
                'notes'               => ['type' => 'TEXT', 'null' => true],
                'recorded_by'         => ['type' => 'BIGINT', 'unsigned' => true],
                'recorded_at'         => ['type' => 'DATETIME', 'constraint' => 6],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('payment_code', 'uq_payment_records_code');
            $this->forge->addKey(['order_id', 'recorded_at'], false, false, 'idx_payment_order_lookup');
            $this->forge->addForeignKey('order_id', 'orders', 'id', 'RESTRICT', 'RESTRICT', 'fk_pay_order');
            $this->forge->addForeignKey('recorded_by', 'users', 'id', 'RESTRICT', 'RESTRICT', 'fk_pay_recorded_by');
            $this->forge->createTable('payment_records', true, self::TABLE_ATTRS);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('payment_records', true);
        $this->forge->dropTable('artwork_reservations', true);
        $this->forge->dropTable('order_status_history', true);
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('enquiries', true);
    }
}

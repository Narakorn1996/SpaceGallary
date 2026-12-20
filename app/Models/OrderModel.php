<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'order_code', 'source_type', 'enquiry_id', 'customer_id',
        'buyer_name', 'buyer_email', 'buyer_phone', 'currency',
        'total_cents', 'paid_cents', 'refunded_cents',
        'order_status', 'payment_status', 'fulfillment_status',
        'sale_confirmed', 'tracking_ref', 'notes', 'revision',
    ];
}

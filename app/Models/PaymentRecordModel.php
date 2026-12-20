<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentRecordModel extends Model
{
    protected $table            = 'payment_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'payment_code', 'order_id', 'record_type', 'payment_method',
        'currency', 'amount_cents', 'reference_no', 'verification_status',
        'payment_date', 'notes', 'recorded_by', 'recorded_at',
    ];
}

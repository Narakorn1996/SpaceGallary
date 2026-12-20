<?php

namespace App\Models;

use CodeIgniter\Model;

class EnquiryModel extends Model
{
    protected $table            = 'enquiries';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'enquiry_code', 'customer_id', 'artwork_id',
        'contact_name', 'contact_email', 'contact_phone', 'contact_channel',
        'artwork_title_snapshot', 'message', 'enquiry_status',
        'quoted_amount_cents', 'quoted_currency', 'quote_notes', 'quoted_at',
        'converted_order_id', 'internal_notes',
    ];
}

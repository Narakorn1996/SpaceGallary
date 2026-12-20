<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table            = 'customers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'customer_code', 'display_name', 'customer_type', 'first_name', 'last_name',
        'email', 'email_normalized', 'phone', 'phone_normalized',
        'country', 'city', 'preferred_channel', 'manual_tags_json',
        'status', 'merged_into_customer_id', 'marketing_consent_status',
        'last_activity_at', 'revision',
    ];
}

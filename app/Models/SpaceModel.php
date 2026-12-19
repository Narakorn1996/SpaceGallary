<?php

namespace App\Models;

use CodeIgniter\Model;

class SpaceModel extends Model
{
    protected $table            = 'spaces';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'space_code', 'space_no', 'slug', 'name_en', 'name_th', 'theme',
        'short_desc_en', 'short_desc_th', 'full_desc_en', 'full_desc_th',
        'location', 'address', 'opening_hours', 'contact_phone',
        'contact_email', 'line_handle', 'hero_media_id', 'display_order',
        'is_open', 'status',
    ];
}

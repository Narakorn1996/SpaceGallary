<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteContentSectionModel extends Model
{
    protected $table            = 'website_content_sections';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'section_code', 'section_key', 'page_key', 'label',
        'eyebrow_en', 'eyebrow_th', 'title_en', 'title_th',
        'body_en', 'body_th', 'hero_media_id', 'display_order', 'status',
    ];
}

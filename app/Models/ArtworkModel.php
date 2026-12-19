<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtworkModel extends Model
{
    protected $table            = 'artworks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'artwork_code', 'artist_id', 'title_en', 'title_th',
        'series_theme', 'medium_tech', 'dimensions', 'year_label',
        'description_en', 'description_th', 'price_usd', 'currency',
        'is_price_tbc', 'status', 'main_media_id', 'video_url',
        'video_title', 'show_in_shop', 'is_demo_sample', 'display_order',
    ];
}

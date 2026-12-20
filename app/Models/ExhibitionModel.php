<?php

namespace App\Models;

use CodeIgniter\Model;

class ExhibitionModel extends Model
{
    protected $table            = 'exhibitions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'exhibition_code', 'slug', 'title_en', 'title_th', 'lead_artist_id',
        'space_id', 'venue', 'date_range_label', 'start_date', 'end_date',
        'description_en', 'description_th', 'cover_media_id', 'display_order',
    ];
}

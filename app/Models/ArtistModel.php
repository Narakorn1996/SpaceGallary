<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtistModel extends Model
{
    protected $table            = 'artists';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    // Strictly excludes id, created_by, created_at, updated_by, updated_at, is_published, is_archived
    protected $allowedFields = [
        'artist_code',
        'slug',
        'name_en',
        'name_th',
        'alias',
        'specialty',
        'nationality',
        'based_in',
        'artistic_style',
        'short_bio_en',
        'short_bio_th',
        'bio_en',
        'bio_th',
        'statement_en',
        'statement_th',
        'portrait_media_id',
        'portrait_alt_en',
        'portrait_alt_th',
        'portrait_credit',
        'show_in_shop',
        'is_featured',
        'is_demo_sample',
        'display_order',
        'legacy_updated_at_raw',
    ];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class MediaAssetModel extends Model
{
    protected $table            = 'media_assets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    // Strictly excludes id, created_by, created_at, updated_by, updated_at
    protected $allowedFields = [
        'media_uid',
        'storage_driver',
        'storage_key',
        'original_filename',
        'mime_type',
        'byte_size',
        'sha256_hash',
        'visibility',
        'uploaded_by',
    ];
}

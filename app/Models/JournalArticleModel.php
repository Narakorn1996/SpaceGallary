<?php

namespace App\Models;

use CodeIgniter\Model;

class JournalArticleModel extends Model
{
    protected $table            = 'journal_articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'article_code', 'slug', 'pillar', 'title_en', 'title_th',
        'excerpt_en', 'excerpt_th', 'content_en', 'content_th',
        'cover_media_id', 'og_media_id', 'video_url', 'video_title',
        'status', 'is_featured', 'display_order', 'published_at',
    ];
}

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
        'author_name', 'artist_id', 'exhibition_id',
        'excerpt_en', 'excerpt_th', 'content_en', 'content_th',
        'cover_media_id', 'cover_alt', 'image_credit', 'og_media_id',
        'video_url', 'video_title', 'video_desc', 'social_caption',
        'seo_title', 'og_title', 'meta_description', 'og_description',
        'status', 'is_featured', 'display_order', 'published_at',
    ];
}

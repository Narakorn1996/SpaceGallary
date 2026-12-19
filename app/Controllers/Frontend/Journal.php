<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\JournalService;

class Journal extends BaseController
{
    public function index(): string
    {
        return view('frontend/journal/index', [
            'page'       => 'journal',
            'dbArticles' => (new JournalService())->getPublished(),
        ]);
    }

    public function detail(?string $slug = null): string
    {
        $target = trim((string) ($slug ?: $this->request->getGet('slug')));
        $article = $target !== '' ? (new JournalService())->getBySlug($target, true) : null;

        return view('frontend/journal/detail', [
            'page'      => 'journal-detail',
            'slug'      => $target,
            'dbArticle' => $article,
        ]);
    }
}

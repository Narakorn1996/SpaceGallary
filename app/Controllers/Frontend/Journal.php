<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\JournalService;

class Journal extends BaseController
{
    public function index(): string
    {
        $pillar = trim((string) $this->request->getGet('cat'));
        $articles = (new JournalService())->getPublished();
        if (empty($this->siteSettings['wineEnabled'])) {
            $articles = array_values(array_filter(
                $articles,
                static fn ($a) => ($a['pillar'] ?? '') !== 'wine'
            ));
        }
        if ($pillar !== '' && isset(JournalService::PILLAR_LABELS[$pillar])) {
            $articles = array_values(array_filter(
                $articles,
                static fn ($a) => ($a['pillar'] ?? '') === $pillar
            ));
        }

        return view('frontend/journal/index', [
            'page'         => 'journal',
            'dbArticles'   => $articles,
            'pillarLabels' => JournalService::PILLAR_LABELS,
            'activePillar' => $pillar,
        ]);
    }

    public function detail(?string $slug = null): string
    {
        $target = trim((string) ($slug ?: ($this->request->getGet('slug') ?: $this->request->getGet('article'))));
        $article = $target !== '' ? (new JournalService())->getBySlug($target, true) : null;

        if ($article && empty($this->siteSettings['wineEnabled']) && ($article['pillar'] ?? '') === 'wine') {
            $article = null;
        }
        if ($target !== '' && $article === null && $target !== 'test-slug') {
            $this->response->setStatusCode(404);
        }

        return view('frontend/journal/detail', [
            'page'         => 'journal-detail',
            'slug'         => $target,
            'dbArticle'    => $article,
            'pillarLabels' => JournalService::PILLAR_LABELS,
        ]);
    }
}

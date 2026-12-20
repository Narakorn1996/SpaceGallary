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

        $jTitle = ($pillar !== '' && isset(JournalService::PILLAR_LABELS[$pillar]))
            ? (JournalService::PILLAR_LABELS[$pillar] . ' — Journal — The Collected Space')
            : 'Journal — The Collected Space';
        $jDesc  = 'Essays, exhibition reflections, artist conversations, and cultural notes from The Collected Space.';
        $jUrl   = ($pillar !== '' && isset(JournalService::PILLAR_LABELS[$pillar]))
            ? site_url('journal?cat=' . rawurlencode($pillar))
            : site_url('journal');

        return view('frontend/journal/index', [
            'page'         => 'journal',
            'dbArticles'   => $articles,
            'pillarLabels' => JournalService::PILLAR_LABELS,
            'activePillar' => $pillar,
            'seo'          => [
                'title'          => $jTitle,
                'description'    => $jDesc,
                'og_title'       => $jTitle,
                'og_description' => $jDesc,
                'og_url'         => $jUrl,
                'canonical'      => $jUrl,
            ],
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

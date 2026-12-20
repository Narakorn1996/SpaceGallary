<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ContentSectionService;
use App\Services\ExhibitionService;
use App\Services\JournalService;
use App\Services\SpaceService;

class Home extends BaseController
{
    public function index(): string
    {
        $wineOn = ! empty($this->siteSettings['wineEnabled']);

        $sections = [];
        foreach ((new ContentSectionService())->getPublishedForPage('home') as $sec) {
            $sections[(string) $sec['section_key']] = $sec;
        }

        $spaces = (new SpaceService())->getPublished();
        $journals = (new JournalService())->getPublished();
        $exhibitions = (new ExhibitionService())->getPublished();

        if (! $wineOn) {
            $journals = array_values(array_filter(
                $journals,
                static fn ($j) => ($j['pillar'] ?? '') !== 'wine'
            ));
            $exhibitions = array_values(array_filter(
                $exhibitions,
                static fn ($e) => strtolower((string) ($e['pillar'] ?? 'art')) !== 'wine'
            ));
            $spaces = array_values(array_filter(
                $spaces,
                static fn ($s) => ! str_contains(strtolower((string) ($s['slug'] ?? '')), 'wine')
            ));
        }

        return view('frontend/home/index', [
            'page'          => 'index',
            'siteSettings'  => $this->siteSettings,
            'dbSections'    => $sections,
            'dbSpaces'      => $spaces,
            'dbJournals'    => array_slice($journals, 0, 3),
            'dbExhibitions' => array_slice($exhibitions, 0, 3),
            'pillarLabels'  => JournalService::PILLAR_LABELS,
        ]);
    }
}

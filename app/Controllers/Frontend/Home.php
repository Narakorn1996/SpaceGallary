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

        $heroSec = $sections['home_hero'] ?? null;
        $homeTitle = $wineOn
            ? 'The Collected Space — Art · Wine · Policy · Way of Life · Health'
            : 'The Collected Space — Art · Policy · Way of Life · Health';
        $homeDesc = trim((string) ($heroSec['body_en'] ?? ($wineOn
            ? 'Where art meets wine, public policy meets the way we live, and health is part of the conversation.'
            : 'Where art, public policy, the way we live, and health meet in conversation.')));
        $homeImg = ($heroSec && ! empty($heroSec['hero_media_uid']))
            ? site_url('media/' . rawurlencode((string) $heroSec['hero_media_uid']))
            : '';

        return view('frontend/home/index', [
            'page'          => 'index',
            'siteSettings'  => $this->siteSettings,
            'dbSections'    => $sections,
            'dbSpaces'      => $spaces,
            'dbJournals'    => array_slice($journals, 0, 3),
            'dbExhibitions' => array_slice($exhibitions, 0, 3),
            'pillarLabels'  => JournalService::PILLAR_LABELS,
            'seo'           => [
                'title'          => $homeTitle,
                'description'    => $homeDesc,
                'og_title'       => $homeTitle,
                'og_description' => $homeDesc,
                'og_url'         => site_url('/'),
                'og_image'       => $homeImg,
                'canonical'      => site_url('/'),
            ],
        ]);
    }
}

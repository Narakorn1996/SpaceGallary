<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ContentSectionService;
use App\Services\SpaceService;

class Spaces extends BaseController
{
    public function index(): string
    {
        $contentSvc = new ContentSectionService();
        $sections = [];
        foreach ($contentSvc->getPublishedForPage('spaces') as $sec) {
            $sections[$sec['section_key']] = $sec;
        }

        return view('frontend/spaces/index', [
            'page'       => 'spaces',
            'dbSpaces'   => (new SpaceService())->getPublished(),
            'dbSections' => $sections,
            'seo'        => [
                'title'          => 'Spaces — The Collected Space',
                'description'    => 'Explore physical gallery and cultural venues in The Collected Space network, starting with Sansai Art Space in Chiang Mai.',
                'og_title'       => 'Spaces — The Collected Space',
                'og_description' => 'Explore physical gallery and cultural venues in The Collected Space network.',
                'og_url'         => site_url('spaces'),
                'canonical'      => site_url('spaces'),
            ],
        ]);
    }

    public function sansai(): string
    {
        $contentSvc = new ContentSectionService();
        $sections = [];
        foreach ($contentSvc->getPublishedForPage('sansai') as $sec) {
            $sections[$sec['section_key']] = $sec;
        }
        $space = (new SpaceService())->getBySlug('sansai', true);
        $sTitle = ($space['name_en'] ?? 'Sansai Art Space') . ' — The Collected Space';
        $sDesc  = trim((string) ($space['short_desc_en'] ?? 'Space No. 01: A heritage home in Sansai, Chiang Mai reopened as a contemporary art gallery and cultural space.'));
        $sImg   = ! empty($space['hero_media_uid']) ? site_url('media/' . rawurlencode((string) $space['hero_media_uid'])) : '';

        return view('frontend/spaces/sansai', [
            'page'       => 'sansai',
            'dbSpace'    => $space,
            'dbSections' => $sections,
            'seo'        => [
                'title'          => $sTitle,
                'description'    => $sDesc,
                'og_title'       => $sTitle,
                'og_description' => $sDesc,
                'og_url'         => site_url('sansai'),
                'og_image'       => $sImg,
                'canonical'      => site_url('sansai'),
            ],
        ]);
    }

    public function bookVisit(): string
    {
        $spaceSvc = new SpaceService();
        $primary  = $spaceSvc->getBySlug('sansai', true);
        if (! $primary) {
            $all     = $spaceSvc->getPublished();
            $primary = $all[0] ?? null;
        }

        return view('frontend/spaces/bookVisit', [
            'page'         => 'book-visit',
            'dbSpace'      => $primary,
            'siteSettings' => $this->siteSettings,
        ]);
    }
}

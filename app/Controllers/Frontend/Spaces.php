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
        ]);
    }

    public function sansai(): string
    {
        $contentSvc = new ContentSectionService();
        $sections = [];
        foreach ($contentSvc->getPublishedForPage('sansai') as $sec) {
            $sections[$sec['section_key']] = $sec;
        }

        return view('frontend/spaces/sansai', [
            'page'       => 'sansai',
            'dbSpace'    => (new SpaceService())->getBySlug('sansai', true),
            'dbSections' => $sections,
        ]);
    }

    public function bookVisit(): string
    {
        return view('frontend/spaces/bookVisit', ['page' => 'book-visit']);
    }
}

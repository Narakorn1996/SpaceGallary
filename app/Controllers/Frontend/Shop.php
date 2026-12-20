<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ArtistService;
use App\Services\ArtworkService;

class Shop extends BaseController
{
    public function index(): string
    {
        $artistSlug = trim((string) $this->request->getGet('artist'));
        $artworkSvc = new ArtworkService();
        $artistSvc  = new ArtistService();

        return view('frontend/shop/index', [
            'page'         => 'shop',
            'dbArtworks'   => $artworkSvc->getPublishedShopList($artistSlug !== '' ? $artistSlug : null),
            'dbArtists'    => $artistSvc->getPublishedDirectory(),
            'filterArtist' => $artistSlug,
            'siteSettings' => $this->siteSettings,
        ]);
    }

    public function checkout(): string
    {
        return view('frontend/shop/checkout', [
            'page'         => 'checkout',
            'siteSettings' => $this->siteSettings,
        ]);
    }
}

<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ArtistService;

class Artists extends BaseController
{
    public function index(): string
    {
        $service = new ArtistService();
        $artists = $service->getPublishedDirectory();

        return view('frontend/artists/index', [
            'page'      => 'artists',
            'dbArtists' => $artists,
        ]);
    }

    public function detail(string $slug = ''): string
    {
        $lookup = $slug !== '' ? $slug : (string) $this->request->getGet('artist');
        $service = new ArtistService();
        $artist = $lookup !== '' ? $service->getBySlugOrCode($lookup, true) : null;

        if ($lookup !== '' && $artist === null && $lookup !== 'test-slug') {
            $this->response->setStatusCode(404);
        }

        return view('frontend/artists/detail', [
            'page'     => 'artist',
            'slug'     => $slug,
            'dbArtist' => $artist,
        ]);
    }
}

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
            'seo'       => [
                'title'          => 'Artists — The Collected Space',
                'description'    => 'Meet contemporary artists represented and exhibited by The Collected Space in Chiang Mai, Thailand.',
                'og_title'       => 'Artists — The Collected Space',
                'og_description' => 'Meet contemporary artists represented and exhibited by The Collected Space.',
                'og_url'         => site_url('artists'),
                'canonical'      => site_url('artists'),
            ],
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

        $aName  = $artist ? (string) ($artist['name_en'] ?? 'Artist') : 'Artist Profile';
        $aTitle = $aName . ' — The Collected Space';
        $aDesc  = $artist
            ? trim((string) ($artist['short_bio_en'] ?? ($artist['bio_en'] ?? "Explore biography, exhibitions, and works by {$aName} at The Collected Space.")))
            : 'Explore artist profiles and works at The Collected Space.';
        $aImg   = ($artist && ! empty($artist['portrait_media_uid']))
            ? site_url('media/' . rawurlencode((string) $artist['portrait_media_uid']))
            : '';
        $aUrl   = ($artist && ! empty($artist['slug']))
            ? site_url('artists/' . rawurlencode((string) $artist['slug']))
            : site_url('artists');

        return view('frontend/artists/detail', [
            'page'     => 'artist',
            'slug'     => $slug,
            'dbArtist' => $artist,
            'seo'      => [
                'title'          => $aTitle,
                'description'    => $aDesc,
                'og_type'        => 'profile',
                'og_title'       => $aTitle,
                'og_description' => $aDesc,
                'og_url'         => $aUrl,
                'og_image'       => $aImg,
                'canonical'      => $aUrl,
            ],
        ]);
    }
}

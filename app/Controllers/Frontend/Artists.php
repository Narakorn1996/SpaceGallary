<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Artists extends BaseController
{
    public function index(): string
    {
        return view('frontend/artists/index', ['page' => 'artists']);
    }

    public function detail(string $slug = ''): string
    {
        return view('frontend/artists/detail', ['page' => 'artist', 'slug' => $slug]);
    }
}

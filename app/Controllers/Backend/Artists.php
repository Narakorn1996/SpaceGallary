<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Artists extends BaseController
{
    public function index(): string
    {
        return view('backend/artists/index', ['page' => 'manage-artists']);
    }

    public function form(): string
    {
        return view('backend/artists/form', ['page' => 'artist-form']);
    }
}

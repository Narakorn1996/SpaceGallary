<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Wine extends BaseController
{
    public function index(): string
    {
        return view('frontend/wine/index', ['page' => 'wine']);
    }

    public function detail(): string
    {
        return view('frontend/wine/detail', ['page' => 'wine-detail']);
    }
}

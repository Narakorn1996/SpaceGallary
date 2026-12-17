<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Spaces extends BaseController
{
    public function index(): string
    {
        return view('frontend/spaces/index', ['page' => 'spaces']);
    }

    public function sansai(): string
    {
        return view('frontend/spaces/sansai', ['page' => 'sansai']);
    }

    public function bookVisit(): string
    {
        return view('frontend/spaces/bookVisit', ['page' => 'book-visit']);
    }
}

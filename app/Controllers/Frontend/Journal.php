<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Journal extends BaseController
{
    public function index(): string
    {
        return view('frontend/journal/index', ['page' => 'journal']);
    }

    public function detail(string $slug = ''): string
    {
        return view('frontend/journal/detail', ['page' => 'journal-detail', 'slug' => $slug]);
    }
}

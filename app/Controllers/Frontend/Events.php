<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Events extends BaseController
{
    public function index(): string
    {
        return view('frontend/events/index', ['page' => 'events']);
    }

    public function exhibition(): string
    {
        return view('frontend/events/exhibition', ['page' => 'exhibition-detail']);
    }

    public function book(): string
    {
        return view('frontend/events/book', ['page' => 'book-event']);
    }
}

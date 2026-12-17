<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index(): string
    {
        return view('frontend/home/index', ['page' => 'index']);
    }
}

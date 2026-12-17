<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Shop extends BaseController
{
    public function index(): string
    {
        return view('frontend/shop/index', ['page' => 'shop']);
    }

    public function checkout(): string
    {
        return view('frontend/shop/checkout', ['page' => 'checkout']);
    }
}

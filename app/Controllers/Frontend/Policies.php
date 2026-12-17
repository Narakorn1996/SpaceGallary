<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Policies extends BaseController
{
    public function privacy(): string
    {
        return view('frontend/policies/privacy', ['page' => 'privacy-pdpa']);
    }

    public function shipping(): string
    {
        return view('frontend/policies/shipping', ['page' => 'shipping-returns']);
    }

    public function terms(): string
    {
        return view('frontend/policies/terms', ['page' => 'terms-of-sale']);
    }
}

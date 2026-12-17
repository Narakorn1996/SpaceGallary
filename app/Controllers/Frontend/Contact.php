<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Contact extends BaseController
{
    public function index(): string
    {
        return view('frontend/contact/index', ['page' => 'contact']);
    }

    public function enquiry(): string
    {
        return view('frontend/contact/enquiry', ['page' => 'enquiry']);
    }

    public function registerInterest(): string
    {
        return view('frontend/contact/registerInterest', ['page' => 'register-interest']);
    }
}

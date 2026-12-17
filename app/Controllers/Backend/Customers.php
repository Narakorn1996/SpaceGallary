<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Customers extends BaseController
{
    public function index(): string
    {
        return view('backend/customers/index', ['page' => 'manage-customers']);
    }
}

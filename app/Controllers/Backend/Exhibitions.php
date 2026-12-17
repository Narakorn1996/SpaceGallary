<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Exhibitions extends BaseController
{
    public function index(): string
    {
        return view('backend/exhibitions/index', ['page' => 'manage-exhibitions']);
    }
}

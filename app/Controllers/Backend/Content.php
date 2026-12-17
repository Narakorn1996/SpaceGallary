<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Content extends BaseController
{
    public function index(): string
    {
        return view('backend/content/index', ['page' => 'manage-content']);
    }
}

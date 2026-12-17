<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Settings extends BaseController
{
    public function index(): string
    {
        return view('backend/settings/index', ['page' => 'website-settings']);
    }
}

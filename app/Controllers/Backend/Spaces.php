<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Spaces extends BaseController
{
    public function index(): string
    {
        return view('backend/spaces/index', ['page' => 'manage-spaces']);
    }
}

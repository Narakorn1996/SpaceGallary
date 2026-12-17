<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('backend/dashboard/index', ['page' => 'dashboard']);
    }

    public function entry(): string
    {
        return view('backend/dashboard/entry', ['page' => 'adminsetting']);
    }
}

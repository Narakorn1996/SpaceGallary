<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class DataPortability extends BaseController
{
    public function index(): string
    {
        return view('backend/dataportability/index', ['page' => 'data-portability']);
    }
}

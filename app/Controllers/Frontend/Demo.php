<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Demo extends BaseController
{
    public function settings(): string
    {
        return view('frontend/demo/settings', ['page' => 'demo-settings']);
    }
}

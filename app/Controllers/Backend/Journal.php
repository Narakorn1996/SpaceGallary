<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;

class Journal extends BaseController
{
    public function index(): string
    {
        return view('backend/journal/index', ['page' => 'manage-journal']);
    }

    public function form(): string
    {
        return view('backend/journal/form', ['page' => 'journal-form']);
    }
}

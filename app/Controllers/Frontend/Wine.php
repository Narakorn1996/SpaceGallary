<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Wine extends BaseController
{
    public function index(): string
    {
        $this->assertWineEnabled();

        return view('frontend/wine/index', [
            'page'               => 'wine',
            'siteSettings'       => $this->siteSettings,
            'wineAgeGateEnabled' => ! empty($this->siteSettings['wineAgeGateEnabled']),
            'wineMinimumAge'     => (int) ($this->siteSettings['wineMinimumAge'] ?? 20),
        ]);
    }

    public function detail(): string
    {
        $this->assertWineEnabled();

        return view('frontend/wine/detail', [
            'page'               => 'wine-detail',
            'siteSettings'       => $this->siteSettings,
            'wineAgeGateEnabled' => ! empty($this->siteSettings['wineAgeGateEnabled']),
            'wineMinimumAge'     => (int) ($this->siteSettings['wineMinimumAge'] ?? 20),
        ]);
    }

    private function assertWineEnabled(): void
    {
        if (empty($this->siteSettings['wineEnabled'])) {
            throw PageNotFoundException::forPageNotFound('Wine mode is currently disabled.');
        }
    }
}

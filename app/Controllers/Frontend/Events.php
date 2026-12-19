<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ExhibitionService;

class Events extends BaseController
{
    public function index(): string
    {
        return view('frontend/events/index', [
            'page'          => 'events',
            'dbExhibitions' => (new ExhibitionService())->getPublished(),
        ]);
    }

    public function exhibition(): string
    {
        $id = (int) $this->request->getGet('id');
        $svc = new ExhibitionService();
        $ex = $id > 0 ? $svc->getById($id) : null;
        if ($ex && (int) ($ex['is_published'] ?? 0) !== 1) {
            $ex = null;
        }

        return view('frontend/events/exhibition', [
            'page'         => 'exhibition-detail',
            'dbExhibition' => $ex,
        ]);
    }

    public function book(): string
    {
        return view('frontend/events/book', ['page' => 'book-event']);
    }
}

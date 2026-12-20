<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ExhibitionService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Events extends BaseController
{
    public function index(): string
    {
        $exhibitions = (new ExhibitionService())->getPublished();
        if (empty($this->siteSettings['wineEnabled'])) {
            $exhibitions = array_values(array_filter(
                $exhibitions,
                static fn ($ex) => strtolower((string) ($ex['pillar'] ?? 'art')) !== 'wine'
            ));
        }

        return view('frontend/events/index', [
            'page'          => 'events',
            'dbExhibitions' => $exhibitions,
        ]);
    }

    public function exhibition(): string
    {
        $id   = (int) $this->request->getGet('id');
        $slug = trim((string) $this->request->getGet('slug'));
        $svc  = new ExhibitionService();
        $ex   = null;

        if ($id > 0) {
            $ex = $svc->getById($id);
            if ($ex && (int) ($ex['is_published'] ?? 0) !== 1) {
                $ex = null;
            }
        } elseif ($slug !== '') {
            $ex = $svc->getBySlug($slug, true);
        }

        if ($id > 0 || $slug !== '') {
            if (! $ex || (empty($this->siteSettings['wineEnabled']) && strtolower((string) ($ex['pillar'] ?? 'art')) === 'wine')) {
                throw PageNotFoundException::forPageNotFound('Exhibition not found or unpublished.');
            }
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

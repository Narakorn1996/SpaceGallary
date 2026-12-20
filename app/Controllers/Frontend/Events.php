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
            'seo'           => [
                'title'          => 'Exhibitions & Events — The Collected Space',
                'description'    => 'Discover current and upcoming exhibitions, dialogues, and cultural gatherings at The Collected Space.',
                'og_title'       => 'Exhibitions & Events — The Collected Space',
                'og_description' => 'Discover current and upcoming exhibitions, dialogues, and cultural gatherings at The Collected Space.',
                'og_url'         => site_url('events'),
                'canonical'      => site_url('events'),
            ],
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

        $exTitle = $ex ? ((string) ($ex['title_en'] ?? 'Exhibition') . ' — The Collected Space') : 'Exhibition — The Collected Space';
        $exDesc  = $ex
            ? trim((string) ($ex['description_en'] ?? 'Exhibition details and featured works at The Collected Space.'))
            : 'Exhibition details and featured works at The Collected Space.';
        $exImg   = ($ex && ! empty($ex['cover_media_uid']))
            ? site_url('media/' . rawurlencode((string) $ex['cover_media_uid']))
            : '';
        $exUrl   = $ex
            ? site_url('exhibition-detail?id=' . (int) $ex['id'])
            : site_url('events');

        return view('frontend/events/exhibition', [
            'page'         => 'exhibition-detail',
            'dbExhibition' => $ex,
            'seo'          => [
                'title'          => $exTitle,
                'description'    => $exDesc,
                'og_title'       => $exTitle,
                'og_description' => $exDesc,
                'og_url'         => $exUrl,
                'og_image'       => $exImg,
                'canonical'      => $exUrl,
            ],
        ]);
    }

    public function book(): string
    {
        $exhibitions = (new ExhibitionService())->getPublished();
        if (empty($this->siteSettings['wineEnabled'])) {
            $exhibitions = array_values(array_filter(
                $exhibitions,
                static fn ($ex) => strtolower((string) ($ex['pillar'] ?? 'art')) !== 'wine'
            ));
        }

        $requestedEvent = trim((string) ($this->request->getGet('event') ?: $this->request->getGet('id') ?: ''));
        $selectedEvent  = null;
        if ($requestedEvent !== '') {
            foreach ($exhibitions as $ex) {
                if ((string) $ex['id'] === $requestedEvent
                    || stripos((string) ($ex['title_en'] ?? ''), $requestedEvent) !== false
                    || strcasecmp((string) ($ex['slug'] ?? ''), $requestedEvent) === 0
                ) {
                    $selectedEvent = $ex;
                    break;
                }
            }
        }
        if ($selectedEvent === null && ! empty($exhibitions)) {
            $selectedEvent = $exhibitions[0];
        }

        return view('frontend/events/book', [
            'page'          => 'book-event',
            'dbExhibitions' => $exhibitions,
            'selectedEvent' => $selectedEvent,
            'siteSettings'  => $this->siteSettings,
        ]);
    }
}

<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ArtworkService;
use App\Services\AuditService;
use App\Services\SpaceService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Contact extends BaseController
{
    private const ALLOWED_CHANNELS = [
        'website_contact',
        'artwork_enquiry',
        'register_interest',
        'event_booking',
        'visit_booking',
    ];

    private const ALLOWED_RETURNS = [
        'contact',
        'enquiry',
        'register-interest',
        'book-event',
        'book-visit',
    ];

    public function index(): string
    {
        $spaceSvc = new SpaceService();
        $primary = $spaceSvc->getBySlug('sansai', true);
        if (! $primary) {
            $all = $spaceSvc->getPublished();
            $primary = $all[0] ?? null;
        }

        $cSpaceName = (string) ($primary['name_en'] ?? 'Sansai Art Space');
        $cDesc = "Contact The Collected Space ({$cSpaceName}) for artwork acquisitions, private gallery viewings, events, and press enquiries.";
        $cImg  = ! empty($primary['hero_media_uid']) ? site_url('media/' . rawurlencode((string) $primary['hero_media_uid'])) : '';

        return view('frontend/contact/index', [
            'page'         => 'contact',
            'dbSpace'      => $primary,
            'siteSettings' => $this->siteSettings,
            'seo'          => [
                'title'          => 'Contact Us — The Collected Space',
                'description'    => $cDesc,
                'og_title'       => 'Contact Us — The Collected Space',
                'og_description' => $cDesc,
                'og_url'         => site_url('contact'),
                'og_image'       => $cImg,
                'canonical'      => site_url('contact'),
            ],
        ]);
    }

    public function enquiry(): string
    {
        $artworkSvc  = new ArtworkService();
        $artworks    = $artworkSvc->getPublishedForEnquiry();
        $requestedId = trim((string) $this->request->getGet('id'));
        $selected    = null;

        if ($requestedId !== '') {
            foreach ($artworks as $aw) {
                if ((string) $aw['id'] === $requestedId || strcasecmp((string) $aw['artwork_code'], $requestedId) === 0) {
                    $selected = $aw;
                    break;
                }
            }
        } elseif (! empty($artworks)) {
            $selected = $artworks[0];
        }

        if ($selected !== null) {
            $full = $artworkSvc->getById((int) $selected['id']);
            if ($full !== null && isset($full['images'])) {
                $selected['images'] = array_values(array_filter(
                    $full['images'],
                    static fn ($img) => (int) ($img['is_published'] ?? 0) === 1
                ));
            }
        }

        return view('frontend/contact/enquiry', [
            'page'            => 'enquiry',
            'dbArtworks'      => $artworks,
            'selectedArtwork' => $selected,
            'requestedId'     => $requestedId,
            'siteSettings'    => $this->siteSettings,
        ]);
    }

    public function registerInterest(): string
    {
        $spaceSvc = new SpaceService();
        $primary  = $spaceSvc->getBySlug('sansai', true);
        if (! $primary) {
            $all     = $spaceSvc->getPublished();
            $primary = $all[0] ?? null;
        }

        return view('frontend/contact/registerInterest', [
            'page'            => 'register-interest',
            'dbSpace'         => $primary,
            'selectedProject' => trim((string) $this->request->getGet('project')),
            'siteSettings'    => $this->siteSettings,
        ]);
    }

    /**
     * CSRF-protected public contact / enquiry / booking form writing to MariaDB `enquiries`.
     */
    public function submitEnquiry(): RedirectResponse
    {
        $rawChannel = trim((string) ($this->request->getPost('contact_channel') ?: $this->request->getPost('channel') ?: 'website_contact'));
        $channel    = in_array($rawChannel, self::ALLOWED_CHANNELS, true) ? $rawChannel : 'website_contact';

        $rawReturn  = trim((string) $this->request->getPost('return_to'));
        $returnPath = in_array($rawReturn, self::ALLOWED_RETURNS, true) ? $rawReturn : 'contact';
        $returnUrl  = site_url($returnPath);

        $artworkId = (int) $this->request->getPost('artwork_id');
        if ($returnPath === 'enquiry' && $artworkId > 0) {
            $returnUrl .= '?id=' . $artworkId;
        }

        $name    = trim((string) $this->request->getPost('name'));
        $email   = trim((string) $this->request->getPost('email'));
        $phone   = trim((string) $this->request->getPost('phone'));
        $message = trim((string) $this->request->getPost('message'));

        // Build structured message lines for specialized public forms
        $metaLines = [];
        $metaMap = [
            'enquiry_type'      => 'Nature of Enquiry',
            'preferred_channel' => 'Preferred Contact Channel',
            'city'              => 'City / Destination',
            'project'           => 'Programme / Location',
            'role'              => 'Primary Engagement',
            'event_title'       => 'Event / Programme',
            'guests'            => 'Guests',
            'session_time'      => 'Session Time',
            'visit_type'        => 'Visit Experience',
            'visit_date'        => 'Preferred Date',
            'visit_slot'        => 'Preferred Time Slot',
            'party_size'        => 'Party Size',
            'language'          => 'Preferred Language',
            'notes'             => 'Notes',
        ];
        foreach ($metaMap as $postKey => $label) {
            $val = trim((string) $this->request->getPost($postKey));
            if ($val !== '') {
                $metaLines[] = "{$label}: {$val}";
            }
        }
        if ($message !== '') {
            $metaLines[] = $channel === 'website_contact' ? $message : "Message: {$message}";
        }
        $fullMessage = implode("\n", $metaLines);

        if ($name === '' || ($email === '' && $phone === '') || $fullMessage === '') {
            return redirect()->to($returnUrl)->withInput()->with('contact_error', 'Please fill in all required fields (name, email or phone, and details/message).');
        }
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return redirect()->to($returnUrl)->withInput()->with('contact_error', 'Please enter a valid email address.');
        }

        $db = \Config\Database::connect();
        if (! $this->hasInsertGrant($db, 'enquiries')) {
            return redirect()->to($returnUrl)->withInput()->with('contact_error', 'Online submission is temporarily unavailable pending database grant activation. Please contact us directly via email or LINE.');
        }

        try {
            $validArtworkId = null;
            $artworkTitleSnapshot = null;
            if ($artworkId > 0) {
                $aw = $db->table('artworks')
                    ->select('id, title_en, artwork_code')
                    ->where('id', $artworkId)
                    ->where('is_published', 1)
                    ->get()
                    ->getRowArray();
                if ($aw) {
                    $validArtworkId = (int) $aw['id'];
                    $artworkTitleSnapshot = (string) $aw['title_en'];
                }
            }

            $sys = $db->table('users')->select('id')->where('actor_code', 'sys-core')->get()->getRowArray();
            $actorId = $sys ? (int) $sys['id'] : 1;
            $now = AuditService::utcNow();
            $code = 'ENQ-' . strtoupper(bin2hex(random_bytes(4)));

            $db->table('enquiries')->insert([
                'enquiry_code'           => $code,
                'artwork_id'             => $validArtworkId,
                'artwork_title_snapshot' => $artworkTitleSnapshot,
                'contact_name'           => $name,
                'contact_email'          => $email !== '' ? $email : null,
                'contact_phone'          => $phone !== '' ? substr($phone, 0, 64) : null,
                'contact_channel'        => $channel,
                'message'                => $fullMessage,
                'enquiry_status'         => 'New',
                'created_by'             => $actorId,
                'created_at'             => $now,
            ]);

            (new AuditService())->record($db, [
                'actor_id'    => null,
                'actor_type'  => 'anonymous_public',
                'module'      => 'enquiries',
                'entity_type' => 'enquiries',
                'entity_id'   => $code,
                'action'      => 'public_submit',
                'new_values'  => ['channel' => $channel, 'artwork_id' => $validArtworkId],
            ]);

            $labels = [
                'artwork_enquiry'   => "Thank you! Your artwork enquiry ({$code}) has been received. A gallery representative will respond within 24 hours.",
                'register_interest' => "Thank you for connecting with us! Your registration reference is {$code}.",
                'event_booking'     => "Thank you! Your event RSVP ({$code}) has been received. We look forward to welcoming you.",
                'visit_booking'     => "Thank you! Your visit appointment request ({$code}) has been received.",
            ];
            $successMsg = $labels[$channel] ?? "Thank you! Your inquiry ({$code}) has been received.";

            return redirect()->to($returnUrl)->with('contact_success', $successMsg)->with('contact_ref', $code);
        } catch (\Throwable $e) {
            return redirect()->to($returnUrl)->withInput()->with('contact_error', 'Could not submit right now. Please try again later.');
        }
    }

    /**
     * CSRF-protected public newsletter subscription endpoint writing to
     * `newsletter_subscriptions` and append-only `consent_events`.
     */
    public function subscribeNewsletter(): ResponseInterface
    {
        $this->response->setHeader('X-CSRF-Refresh', csrf_hash());
        $allowedSources = ['homepage_splash_modal', 'footer_newsletter'];
        $rawSource = $this->request->getPost('consent_source');
        if ($rawSource !== null) {
            if (! is_string($rawSource) || ! in_array(trim($rawSource), $allowedSources, true)) {
                return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'message' => 'Invalid newsletter source.']);
            }
            $consentSource = trim($rawSource);
        } else {
            $consentSource = 'homepage_splash_modal';
        }
        $interests = $this->request->getPost('interest');
        $evidence = null;
        if ($this->request->getPost('interest_form') !== null || $interests !== null) {
            $allowed = ['news', 'works', 'promotions'];
            if (! is_array($interests) || ! array_is_list($interests) || count($interests) < 1
                || count($interests) > count($allowed)
                || array_filter($interests, static fn ($item) => ! in_array($item, $allowed, true))) {
                return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'message' => 'Please choose valid newsletter interests.']);
            }
            $evidence = 'Newsletter interests: ' . implode(', ', array_intersect($allowed, $interests));
        }

        $email   = strtolower(trim((string) $this->request->getPost('email')));
        $consent = ! empty($this->request->getPost('consent'));

        if (! $consent) {
            return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'message' => 'Please confirm PDPA consent before subscribing.']);
        }
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'message' => 'Please enter a valid email address.']);
        }

        $db = \Config\Database::connect();
        if (! $this->hasInsertGrant($db, 'newsletter_subscriptions') || ! $this->hasInsertGrant($db, 'consent_events')) {
            return $this->response->setStatusCode(503)->setJSON(['ok' => false, 'message' => 'Newsletter signup is temporarily unavailable pending Phase 05C grant activation.']);
        }

        try {
            $sys = $db->table('users')->select('id')->where('actor_code', 'sys-core')->get()->getRowArray();
            $actorId = $sys ? (int) $sys['id'] : 1;
            $now = AuditService::utcNow();

            $existing = $db->table('newsletter_subscriptions')->where('email_normalized', $email)->get()->getRowArray();
            if ($existing) {
                $subId = (int) $existing['id'];
                $db->table('newsletter_subscriptions')->where('id', $subId)->update([
                    'subscription_status' => 'Subscribed',
                    'consent_status'      => 'Granted',
                    'consent_source'      => $consentSource,
                    'subscribed_at'       => $now,
                    'unsubscribed_at'     => null,
                    'updated_by'          => $actorId,
                    'updated_at'          => $now,
                ]);
            } else {
                $db->table('newsletter_subscriptions')->insert([
                    'email'               => $email,
                    'email_normalized'    => $email,
                    'subscription_status' => 'Subscribed',
                    'consent_status'      => 'Granted',
                    'consent_source'      => $consentSource,
                    'subscribed_at'       => $now,
                    'created_by'          => $actorId,
                    'created_at'          => $now,
                ]);
                $subId = (int) $db->insertID();
            }

            $db->table('consent_events')->insert([
                'event_code'      => 'CNS-' . strtoupper(bin2hex(random_bytes(4))),
                'subscription_id' => $subId,
                'channel'         => 'newsletter',
                'consent_status'  => 'Granted',
                'consent_source'  => $consentSource,
                'policy_version'  => 'PDPA-v1',
                'evidence_note'   => $evidence,
                'recorded_by'     => $actorId,
                'recorded_at'     => $now,
            ]);

            return $this->response->setJSON(['ok' => true, 'message' => 'Thank you for subscribing to The Collected Space.']);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['ok' => false, 'message' => 'Could not save subscription.']);
        }
    }

    private function hasInsertGrant(\CodeIgniter\Database\ConnectionInterface $db, string $table): bool
    {
        try {
            $dbName = $db->getDatabase();
            $row = $db->query(
                "SELECT COUNT(*) AS c FROM information_schema.TABLE_PRIVILEGES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND PRIVILEGE_TYPE = 'INSERT'",
                [$dbName, $table]
            )->getRowArray();
            return ((int) ($row['c'] ?? 0)) > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }
}

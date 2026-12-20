<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\AuditService;
use App\Services\SpaceService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Contact extends BaseController
{
    public function index(): string
    {
        $spaceSvc = new SpaceService();
        $primary = $spaceSvc->getBySlug('sansai', true);
        if (! $primary) {
            $all = $spaceSvc->getPublished();
            $primary = $all[0] ?? null;
        }

        return view('frontend/contact/index', [
            'page'         => 'contact',
            'dbSpace'      => $primary,
            'siteSettings' => $this->siteSettings,
        ]);
    }

    public function enquiry(): string
    {
        return view('frontend/contact/enquiry', ['page' => 'enquiry']);
    }

    public function registerInterest(): string
    {
        return view('frontend/contact/registerInterest', ['page' => 'register-interest']);
    }

    /**
     * CSRF-protected public contact / enquiry form writing to MariaDB `enquiries`.
     */
    public function submitEnquiry(): RedirectResponse
    {
        $name    = trim((string) $this->request->getPost('name'));
        $email   = trim((string) $this->request->getPost('email'));
        $phone   = trim((string) $this->request->getPost('phone'));
        $channel = trim((string) ($this->request->getPost('channel') ?: 'website_contact'));
        $message = trim((string) $this->request->getPost('message'));

        if ($name === '' || ($email === '' && $phone === '') || $message === '') {
            return redirect()->to(site_url('contact'))->withInput()->with('contact_error', 'Please fill in your name, contact email or phone, and message.');
        }
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return redirect()->to(site_url('contact'))->withInput()->with('contact_error', 'Please enter a valid email address.');
        }

        $db = \Config\Database::connect();
        if (! $this->hasInsertGrant($db, 'enquiries')) {
            return redirect()->to(site_url('contact'))->withInput()->with('contact_error', 'Online enquiry submission is temporarily unavailable pending database grant activation. Please contact us directly via email or LINE.');
        }

        try {
            $sys = $db->table('users')->select('id')->where('actor_code', 'sys-core')->get()->getRowArray();
            $actorId = $sys ? (int) $sys['id'] : 1;
            $now = AuditService::utcNow();
            $code = 'ENQ-' . strtoupper(bin2hex(random_bytes(4)));

            $db->table('enquiries')->insert([
                'enquiry_code'    => $code,
                'contact_name'    => $name,
                'contact_email'   => $email !== '' ? $email : null,
                'contact_phone'   => $phone !== '' ? $phone : null,
                'contact_channel' => substr($channel, 0, 32),
                'message'         => $message,
                'enquiry_status'  => 'New',
                'created_by'      => $actorId,
                'created_at'      => $now,
            ]);

            (new AuditService())->record($db, [
                'actor_id'    => null,
                'actor_type'  => 'anonymous_public',
                'module'      => 'enquiries',
                'entity_type' => 'enquiries',
                'entity_id'   => $code,
                'action'      => 'public_submit',
                'new_values'  => ['channel' => $channel],
            ]);

            return redirect()->to(site_url('contact'))->with('contact_success', "Thank you! Your inquiry ({$code}) has been received.");
        } catch (\Throwable $e) {
            return redirect()->to(site_url('contact'))->withInput()->with('contact_error', 'Could not submit inquiry right now. Please try again later.');
        }
    }

    /**
     * CSRF-protected public newsletter subscription endpoint writing to
     * `newsletter_subscriptions` and append-only `consent_events`.
     */
    public function subscribeNewsletter(): ResponseInterface
    {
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
                    'consent_source'      => 'homepage_splash_modal',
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
                    'consent_source'      => 'homepage_splash_modal',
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
                'consent_source'  => 'homepage_splash_modal',
                'policy_version'  => 'PDPA-v1',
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

<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Services\ArtistService;
use App\Services\ArtworkService;
use App\Services\OrderService;
use CodeIgniter\HTTP\RedirectResponse;

class Shop extends BaseController
{
    public function index(): string
    {
        $artistSlug = trim((string) $this->request->getGet('artist'));
        $artworkSvc = new ArtworkService();
        $artistSvc  = new ArtistService();

        $artists = $artistSvc->getPublishedDirectory();
        $artistTitle = 'Shop — The Collected Space';
        $artistDesc  = 'Browse original contemporary artworks available from The Collected Space, with certificates of authenticity and worldwide crating.';
        if ($artistSlug !== '') {
            foreach ($artists as $a) {
                if (($a['slug'] ?? '') === $artistSlug) {
                    $artistTitle = 'Works by ' . (string) $a['name_en'] . ' — Shop — The Collected Space';
                    $artistDesc  = 'Browse original works by ' . (string) $a['name_en'] . ' available at The Collected Space.';
                    break;
                }
            }
        }
        $shopUrl = $artistSlug !== ''
            ? site_url('shop?artist=' . rawurlencode($artistSlug))
            : site_url('shop');

        return view('frontend/shop/index', [
            'page'         => 'shop',
            'dbArtworks'   => $artworkSvc->getPublishedShopList($artistSlug !== '' ? $artistSlug : null),
            'dbArtists'    => $artists,
            'filterArtist' => $artistSlug,
            'siteSettings' => $this->siteSettings,
            'seo'          => [
                'title'          => $artistTitle,
                'description'    => $artistDesc,
                'og_title'       => $artistTitle,
                'og_description' => $artistDesc,
                'og_url'         => $shopUrl,
                'canonical'      => $shopUrl,
            ],
        ]);
    }

    public function checkout(): string
    {
        $artworks = (new ArtworkService())->getPublishedShopList();
        $preselectId = trim((string) $this->request->getGet('id'));

        return view('frontend/shop/checkout', [
            'page'         => 'checkout',
            'dbArtworks'   => $artworks,
            'preselectId'  => $preselectId,
            'siteSettings' => $this->siteSettings,
        ]);
    }

    /**
     * CSRF-protected public checkout submission creating Pending / Unpaid
     * records in MariaDB `orders` & `order_items`.
     * Live payment gateway integration remains strictly fail-closed.
     */
    public function submitCheckout(): RedirectResponse
    {
        $methods = is_array($this->siteSettings['payment']['methods'] ?? null)
            ? $this->siteSettings['payment']['methods']
            : [];
        $enabledMethods = array_keys(array_filter($methods, static fn ($v) => ! empty($v)));

        $payMethod = trim((string) $this->request->getPost('payment_method'));
        if ($enabledMethods === []) {
            return redirect()->to(site_url('checkout'))->withInput()->with('checkout_error', 'Online payment methods are currently unavailable. Please contact the gallery or submit an enquiry.');
        }
        if ($payMethod === '' || ! in_array($payMethod, $enabledMethods, true)) {
            return redirect()->to(site_url('checkout'))->withInput()->with('checkout_error', 'Please select an enabled payment method.');
        }

        $rawIds = $this->request->getPost('artwork_ids');
        $artworkIds = is_array($rawIds) ? $rawIds : [];

        try {
            $order = (new OrderService())->createPublicCheckoutOrder([
                'artwork_ids'    => $artworkIds,
                'buyer_name'     => (string) $this->request->getPost('buyer_name'),
                'buyer_email'    => (string) $this->request->getPost('buyer_email'),
                'buyer_phone'    => (string) $this->request->getPost('buyer_phone'),
                'address'        => (string) $this->request->getPost('address'),
                'city'           => (string) $this->request->getPost('city'),
                'postcode'       => (string) $this->request->getPost('postcode'),
                'delivery_mode'  => (string) ($this->request->getPost('delivery_mode') ?: 'collect'),
                'payment_method' => $payMethod,
            ]);

            return redirect()->to(site_url('checkout'))
                ->with('checkout_success', 'Your purchase request has been recorded. No online payment has been processed.')
                ->with('checkout_order', $order);
        } catch (\InvalidArgumentException $e) {
            return redirect()->to(site_url('checkout'))->withInput()->with('checkout_error', $e->getMessage());
        } catch (\Throwable $e) {
            return redirect()->to(site_url('checkout'))->withInput()->with('checkout_error', 'Could not record purchase request right now. Please try again or submit an enquiry.');
        }
    }
}

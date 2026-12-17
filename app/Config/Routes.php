<?php

use CodeIgniter\Router\RouteCollection;
use Config\SitePages;

/** @var RouteCollection $routes */

$routes->group('', ['namespace' => 'App\Controllers\Frontend'], static function (RouteCollection $routes) {
    $routes->get('/', 'Home::index');
    $routes->get('spaces', 'Spaces::index');
    $routes->get('sansai', 'Spaces::sansai');
    $routes->get('artists', 'Artists::index');
    $routes->get('artists/(:segment)', 'Artists::detail/$1');
    $routes->get('artist', 'Artists::detail');
    $routes->get('journal', 'Journal::index');
    $routes->get('journal/(:segment)', 'Journal::detail/$1');
    $routes->get('journal-detail', 'Journal::detail');
    $routes->get('events', 'Events::index');
    $routes->get('exhibition-detail', 'Events::exhibition');
    $routes->get('book-event', 'Events::book');
    $routes->get('book-visit', 'Spaces::bookVisit');
    $routes->get('shop', 'Shop::index');
    $routes->get('checkout', 'Shop::checkout');
    $routes->get('wine', 'Wine::index');
    $routes->get('wine-detail', 'Wine::detail');
    $routes->get('contact', 'Contact::index');
    $routes->get('enquiry', 'Contact::enquiry');
    $routes->get('register-interest', 'Contact::registerInterest');
    $routes->get('privacy-pdpa', 'Policies::privacy');
    $routes->get('shipping-returns', 'Policies::shipping');
    $routes->get('terms-of-sale', 'Policies::terms');
    $routes->get('demo-settings', 'Demo::settings', ['filter' => 'admin']);
});

$routes->group('backend', ['namespace' => 'App\Controllers\Backend'], static function (RouteCollection $routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::authenticate');
});

$routes->group('backend', ['namespace' => 'App\Controllers\Backend', 'filter' => 'admin'], static function (RouteCollection $routes) {
    $routes->post('logout', 'Auth::logout');
    $routes->get('/', 'Dashboard::index');
    $routes->get('entry', 'Dashboard::entry');
    $routes->get('artists', 'Artists::index');
    $routes->get('artists/form', 'Artists::form');
    $routes->get('artworks', 'Artworks::index');
    $routes->get('exhibitions', 'Exhibitions::index');
    $routes->get('journal', 'Journal::index');
    $routes->get('journal/form', 'Journal::form');
    $routes->get('content', 'Content::index');
    $routes->get('spaces', 'Spaces::index');
    $routes->get('orders', 'Orders::index');
    $routes->get('customers', 'Customers::index');
    $routes->get('data-portability', 'DataPortability::index');
    $routes->get('settings', 'Settings::index');
});

// Keep old bookmarks, including query parameters used by detail and edit forms.
foreach ([SitePages::FRONTEND, SitePages::BACKEND] as $group) {
    foreach ($group as $page => [$path]) {
        $prefix = str_starts_with($path, 'backend') ? 'backend/' : '';
        $routes->get($prefix . $page . '.html', static function () use ($path) {
            $query = service('request')->getUri()->getQuery();
            return redirect()->to(site_url($path) . ($query === '' ? '' : '?' . $query), 302);
        });
    }
}
$routes->get('frontend/index.html', static fn () => redirect()->to(site_url()));

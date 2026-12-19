<?php

use CodeIgniter\Router\RouteCollection;
use Config\SitePages;

/** @var RouteCollection $routes */

$routes->get('media/(:segment)', '\App\Controllers\Media::show/$1');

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
    $routes->get('artists', 'Artists::index', ['filter' => 'permission:artists.read']);
    $routes->get('artists/form', 'Artists::form', ['filter' => 'permission:artists.write']);
    $routes->post('artists/save', 'Artists::save', ['filter' => 'permission:artists.write']);
    $routes->post('artists/(:num)/publish', 'Artists::publish/$1', ['filter' => 'permission:artists.publish']);
    $routes->post('artists/(:num)/archive', 'Artists::archive/$1', ['filter' => 'permission:artists.archive']);
    $routes->post('artists/(:num)/media', 'Artists::uploadMedia/$1', ['filter' => 'permission:media.write']);
    $routes->post('artists/(:num)/child/(:segment)/save', 'Artists::saveChild/$1/$2', ['filter' => 'permission:artists.write']);
    $routes->post('artists/(:num)/child/(:segment)/(:num)/delete', 'Artists::deleteChild/$1/$2/$3', ['filter' => 'permission:artists.write']);
    $routes->post('artists/(:num)/child/(:segment)/reorder', 'Artists::reorderChild/$1/$2', ['filter' => 'permission:artists.write']);
    $routes->get('artworks', 'Artworks::index', ['filter' => 'permission:artworks.read']);
    $routes->post('artworks/save', 'Artworks::save', ['filter' => 'permission:artworks.write']);
    $routes->post('artworks/(:num)/publish', 'Artworks::publish/$1', ['filter' => 'permission:artworks.publish']);
    $routes->post('artworks/(:num)/media', 'Artworks::uploadMedia/$1', ['filter' => 'permission:media.write']);

    $routes->get('exhibitions', 'Exhibitions::index', ['filter' => 'permission:exhibitions.read']);
    $routes->post('exhibitions/save', 'Exhibitions::save', ['filter' => 'permission:exhibitions.write']);
    $routes->post('exhibitions/(:num)/publish', 'Exhibitions::publish/$1', ['filter' => 'permission:exhibitions.publish']);
    $routes->post('exhibitions/(:num)/link-artwork', 'Exhibitions::linkArtwork/$1', ['filter' => 'permission:exhibitions.write']);
    $routes->post('exhibitions/(:num)/unlink-artwork/(:num)', 'Exhibitions::unlinkArtwork/$1/$2', ['filter' => 'permission:exhibitions.write']);
    $routes->post('exhibitions/(:num)/media', 'Exhibitions::uploadCover/$1', ['filter' => 'permission:media.write']);

    $routes->get('journal', 'Journal::index', ['filter' => 'permission:journal.read']);
    $routes->get('journal/form', 'Journal::form', ['filter' => 'permission:journal.write']);
    $routes->post('journal/save', 'Journal::save', ['filter' => 'permission:journal.write']);
    $routes->post('journal/(:num)/media', 'Journal::uploadCover/$1', ['filter' => 'permission:media.write']);

    $routes->get('content', 'Content::index', ['filter' => 'permission:content.read']);
    $routes->post('content/save', 'Content::save', ['filter' => 'permission:content.write']);

    $routes->get('spaces', 'Spaces::index', ['filter' => 'permission:spaces.read']);
    $routes->post('spaces/save', 'Spaces::save', ['filter' => 'permission:spaces.write']);
    $routes->post('spaces/(:num)/media', 'Spaces::uploadHero/$1', ['filter' => 'permission:media.write']);

    $routes->get('orders', 'Orders::index');
    $routes->get('customers', 'Customers::index');
    $routes->get('data-portability', 'DataPortability::index');
    $routes->get('settings', 'Settings::index', ['filter' => 'permission:settings.read']);
    $routes->post('settings/save', 'Settings::save', ['filter' => 'permission:settings.write']);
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

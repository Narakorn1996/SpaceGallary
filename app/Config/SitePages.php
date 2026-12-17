<?php

namespace Config;

// Legacy names are used only for redirects and offline demo exports.
final class SitePages
{
    public const FRONTEND = [
        'index' => ['', 'frontend/home/index'],
        'spaces' => ['spaces', 'frontend/spaces/index'],
        'sansai' => ['sansai', 'frontend/spaces/sansai'],
        'artists' => ['artists', 'frontend/artists/index'],
        'artist' => ['artist', 'frontend/artists/detail'],
        'journal' => ['journal', 'frontend/journal/index'],
        'journal-detail' => ['journal-detail', 'frontend/journal/detail'],
        'events' => ['events', 'frontend/events/index'],
        'exhibition-detail' => ['exhibition-detail', 'frontend/events/exhibition'],
        'book-event' => ['book-event', 'frontend/events/book'],
        'book-visit' => ['book-visit', 'frontend/spaces/bookVisit'],
        'shop' => ['shop', 'frontend/shop/index'],
        'checkout' => ['checkout', 'frontend/shop/checkout'],
        'wine' => ['wine', 'frontend/wine/index'],
        'wine-detail' => ['wine-detail', 'frontend/wine/detail'],
        'contact' => ['contact', 'frontend/contact/index'],
        'enquiry' => ['enquiry', 'frontend/contact/enquiry'],
        'register-interest' => ['register-interest', 'frontend/contact/registerInterest'],
        'privacy-pdpa' => ['privacy-pdpa', 'frontend/policies/privacy'],
        'shipping-returns' => ['shipping-returns', 'frontend/policies/shipping'],
        'terms-of-sale' => ['terms-of-sale', 'frontend/policies/terms'],
        'demo-settings' => ['demo-settings', 'frontend/demo/settings'],
    ];

    public const BACKEND = [
        'dashboard' => ['backend', 'backend/dashboard/index'],
        'adminsetting' => ['backend/entry', 'backend/dashboard/entry'],
        'manage-artists' => ['backend/artists', 'backend/artists/index'],
        'artist-form' => ['backend/artists/form', 'backend/artists/form'],
        'manage-arts' => ['backend/artworks', 'backend/artworks/index'],
        'manage-exhibitions' => ['backend/exhibitions', 'backend/exhibitions/index'],
        'manage-journal' => ['backend/journal', 'backend/journal/index'],
        'journal-form' => ['backend/journal/form', 'backend/journal/form'],
        'manage-content' => ['backend/content', 'backend/content/index'],
        'manage-spaces' => ['backend/spaces', 'backend/spaces/index'],
        'manage-orders' => ['backend/orders', 'backend/orders/index'],
        'manage-customers' => ['backend/customers', 'backend/customers/index'],
        'data-portability' => ['backend/data-portability', 'backend/dataportability/index'],
        'website-settings' => ['backend/settings', 'backend/settings/index'],
    ];

}

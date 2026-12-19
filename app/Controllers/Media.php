<?php

namespace App\Controllers;

use App\Services\MediaStorageService;
use App\Services\RbacService;
use CodeIgniter\HTTP\ResponseInterface;

class Media extends BaseController
{
    public function show(string $mediaUid): ResponseInterface
    {
        $adminUserId = (int) session('admin_user_id');
        $isAuthorizedAdmin = false;
        if (session('admin') === true && $adminUserId > 0) {
            $rbac = new RbacService();
            foreach (['artists.read', 'artworks.read', 'exhibitions.read', 'spaces.read', 'content.read', 'journal.read'] as $perm) {
                if ($rbac->hasPermission($adminUserId, $perm)) {
                    $isAuthorizedAdmin = true;
                    break;
                }
            }
        }

        $svc = new MediaStorageService();
        $resolved = $svc->resolveForServing($mediaUid, $isAuthorizedAdmin);

        if ($resolved === null) {
            return $this->response->setStatusCode(404)
                ->setHeader('Cache-Control', 'private, no-store')
                ->setBody('Media not found');
        }

        $publiclyVisible = ($svc->resolveForServing($mediaUid, false) !== null);
        $cacheControl = $publiclyVisible ? 'public, max-age=300, must-revalidate' : 'private, no-store';

        return $this->response
            ->setHeader('Content-Type', $resolved['mime'])
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', $cacheControl)
            ->setBody((string) file_get_contents($resolved['path']));
    }
}

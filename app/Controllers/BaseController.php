<?php

namespace App\Controllers;

use App\Services\WebsiteSettingsService;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides shared initialization and global live MariaDB
 * `$siteSettings` injection for all frontend & backend views.
 */
abstract class BaseController extends Controller
{
    /**
     * Authoritative Website Settings loaded from MariaDB (`site_config_v1`).
     *
     * @var array<string, mixed>
     */
    protected array $siteSettings = [];

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->siteSettings = $this->loadFailClosedSiteSettings();
        \Config\Services::renderer()->setVar('siteSettings', $this->siteSettings);
    }

    /**
     * Load live Website Settings from MariaDB with fail-closed defaults on error.
     *
     * @return array<string, mixed>
     */
    private function loadFailClosedSiteSettings(): array
    {
        try {
            $cfg = (new WebsiteSettingsService())->getConfig();
            if (is_array($cfg['settings'] ?? null)) {
                return $cfg['settings'];
            }
        } catch (\Throwable $e) {
            // Fall through to strict fail-closed defaults so public pages never crash
        }

        return [
            'currency'               => 'USD',
            'integrationEnabled'     => false,
            'wineEnabled'            => false,
            'wineEventsEnabled'      => false,
            'wineOnlineSalesEnabled' => false,
            'wineAgeGateEnabled'     => true,
            'wineMinimumAge'         => 20,
            'bankTransferEnabled'    => false,
            'socialMedia'            => [
                'facebook'         => ['enabled' => false, 'url' => ''],
                'instagram'        => ['enabled' => false, 'url' => ''],
                'showInNewsletter' => false,
            ],
            'payment'                => [
                'methods'             => [
                    'card'         => true,
                    'paypal'       => true,
                    'stripe'       => true,
                    'bankTransfer' => false,
                ],
                'bankTransferDetails' => [
                    'bankName'      => '',
                    'accountHolder' => '',
                    'accountNumber' => '',
                    'branch'        => '',
                    'swift'         => '',
                    'instructions'  => '',
                ],
            ],
        ];
    }
}

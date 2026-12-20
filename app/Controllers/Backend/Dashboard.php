<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Models\ArtistModel;
use App\Models\ArtworkModel;
use App\Models\ExhibitionModel;
use App\Models\JournalArticleModel;
use App\Models\SpaceModel;
use App\Services\WebsiteSettingsService;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $data = $this->buildDashboardData('dashboard');
        $data['latestArtworks'] = $this->loadLatestArtworks(5);

        return view('backend/dashboard/index', $data);
    }

    public function entry(): string
    {
        $data = $this->buildDashboardData('adminsetting');

        return view('backend/dashboard/entry', $data);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDashboardData(string $page): array
    {
        $artistModel     = new ArtistModel();
        $artworkModel    = new ArtworkModel();
        $exhibitionModel = new ExhibitionModel();
        $spaceModel      = new SpaceModel();
        $journalModel    = new JournalArticleModel();
        $settingsSvc     = new WebsiteSettingsService();

        $config   = $settingsSvc->getConfig();
        $settings = $config['settings'] ?? [];

        $artistsTotal      = (int) $artistModel->where('is_archived', 0)->countAllResults();
        $artistsPublished  = (int) $artistModel->where(['is_archived' => 0, 'is_published' => 1])->countAllResults();
        $shopArtistsCount  = (int) $artistModel->where(['is_archived' => 0, 'is_published' => 1, 'show_in_shop' => 1])->countAllResults();

        $artworksTotal     = (int) $artworkModel->countAllResults();
        $artworksPublished = (int) $artworkModel->where('is_published', 1)->countAllResults();
        $artworksInShop    = (int) $artworkModel->where(['is_published' => 1, 'show_in_shop' => 1])->countAllResults();

        $exhTotal          = (int) $exhibitionModel->countAllResults();
        $exhPublished      = (int) $exhibitionModel->where('is_published', 1)->countAllResults();
        $exhCurrent        = (int) $exhibitionModel->where(['is_published' => 1, 'currently_exhibiting' => 1])->countAllResults();

        $spacesTotal       = (int) $spaceModel->countAllResults();
        $spacesPublished   = (int) $spaceModel->where('status', 'published')->countAllResults();

        $journalTotal      = (int) $journalModel->countAllResults();
        $journalPublished  = (int) $journalModel->where('status', 'published')->countAllResults();

        $roles = (array) (session('admin_roles') ?? []);
        $perms = (array) (session('admin_permissions') ?? []);
        $isSuperAdmin = in_array('super_admin', $roles, true);

        return [
            'page'         => $page,
            'isSuperAdmin' => $isSuperAdmin,
            'permissions'  => $perms,
            'kpis'         => [
                'artistsTotal'      => $artistsTotal,
                'artistsPublished'  => $artistsPublished,
                'shopArtistsCount'  => $shopArtistsCount,
                'artworksTotal'     => $artworksTotal,
                'artworksPublished' => $artworksPublished,
                'artworksInShop'    => $artworksInShop,
                'exhTotal'          => $exhTotal,
                'exhPublished'      => $exhPublished,
                'exhCurrent'        => $exhCurrent,
                'spacesTotal'       => $spacesTotal,
                'spacesPublished'   => $spacesPublished,
                'journalTotal'      => $journalTotal,
                'journalPublished'  => $journalPublished,
                'wineEnabled'       => (bool) ($settings['wineEnabled'] ?? false),
                'wineMinimumAge'    => (int) ($settings['wineMinimumAge'] ?? 20),
                'currency'          => (string) ($settings['currency'] ?? 'USD'),
                'configVersion'     => (int) ($config['config_version'] ?? 1),
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadLatestArtworks(int $limit): array
    {
        $artworkModel = new ArtworkModel();

        return $artworkModel
            ->select('artworks.id, artworks.artwork_code, artworks.title_en, artworks.title_th, artworks.series_theme, artworks.medium_tech, artworks.dimensions, artworks.year_label, artworks.price_usd, artworks.currency, artworks.is_price_tbc, artworks.status, artworks.is_published, artworks.main_media_id, media_assets.media_uid, artists.name_en AS artist_name')
            ->join('artists', 'artists.id = artworks.artist_id', 'left')
            ->join('media_assets', 'media_assets.id = artworks.main_media_id', 'left')
            ->orderBy('artworks.display_order', 'ASC')
            ->orderBy('artworks.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}

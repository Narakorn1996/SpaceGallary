<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Phase 05B Idempotent P0 Seeder.
 * Seeds approved prototype P0 data (NP-01..NP-13 artworks, EXH-01, Sansai Spaces, Website Settings)
 * without fabricating missing metadata or overwriting user-edited records.
 */
class Phase05bP0Seeder extends Seeder
{
    public function run(): void
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start Phase05bP0Seeder transaction');
        }

        try {
            $artistsSeeder = new ArtistsSliceSeeder($this->config, $this->db);
            $artistsSeeder->run();

            $actor = $this->db->table('users')->where('actor_code', 'sys-migration')->get()->getRowArray();
            $narongchai = $this->db->table('artists')->where('artist_code', 'art-narongchai')->get()->getRowArray();
            if (! $actor || ! $narongchai) {
                throw new \RuntimeException('Missing sys-migration or art-narongchai prerequisite');
            }
            $actorId = (int) $actor['id'];
            $narongchaiId = (int) $narongchai['id'];
            $now = gmdate('Y-m-d H:i:s') . '.000000';
            $batchUid = 'seed-p05b-p0-v1';

            // 1. Artworks NP-01..NP-13 (from public/assets/js/data.js)
            $works = [
                ['NP-01', 'Wetland of Love', 'พื้นที่ชุ่มรัก', 'Lotus & Water', 'Acrylic on canvas', '139 × 296 cm (diptych)', '2568 BE (2025)'],
                ['NP-02', 'Nightfall', 'รัตติกาล', 'Nightfall', 'Acrylic on canvas', '130 × 150 cm', '2567 BE (2024)'],
                ['NP-03', 'By a Certain Seashore', 'ณ ริมทะเลแห่งหนึ่ง', 'Birds & Forest', 'Acrylic on canvas', '100 × 120 cm', '2569 BE (2026)'],
                ['NP-04', 'Water Lotus II', 'บัวพันน้ำ (2)', 'Lotus & Water', 'Acrylic on canvas', '100 × 120 cm', '2569 BE (2026)'],
                ['NP-05', 'Water Lotus I', 'บัวพันน้ำ', 'Lotus & Water', 'Acrylic on canvas', '100 × 120 cm', '2569 BE (2026)'],
                ['NP-06', 'Pied Kingfishers', 'นกกระเต็นปักหลัก', 'Birds & Forest', 'Acrylic on canvas', '80 × 100 cm', '2567 BE (2024)'],
                ['NP-07', 'Interconnected Lives', 'ชีวิตสัมพันธ์', 'Birds & Forest', 'Acrylic on canvas', '80 × 60 cm', '2569 BE (2026)'],
                ['NP-08', 'Nightfall (Owl)', 'รัตติกาล', 'Nightfall', 'Acrylic on canvas', '80 × 60 cm', '2567 BE (2024)'],
                ['NP-09', 'Lotus Pond', 'บึงบัว', 'Lotus & Water', 'Acrylic on canvas', 'Ø 70 cm (tondo)', '2568 BE (2025)'],
                ['NP-10', "Gurney's Pittas and Rafflesia", 'นกแต้วแร้วท้องดำกับดอกบัวผุด', 'Birds & Forest', 'Acrylic on canvas', '60 × 70 cm', '2564 BE (2021)'],
                ['NP-11', 'Serenity', 'สงบสุข', 'Lotus & Water', 'Acrylic on canvas', '50 × 40 cm', '2569 BE (2026)'],
                ['NP-12', 'Nightfall (Owls, fan)', 'รัตติกาล', 'Nightfall', 'Acrylic on wood panel', '35 × 45 cm', '2567 BE (2024)'],
                ['NP-13', 'Untitled (triptych)', 'ไม่ระบุชื่อ', 'Nightfall', 'Acrylic on canvas', 'TBC', 'TBC'],
            ];

            $artworkIds = [];
            foreach ($works as $idx => [$code, $tEn, $tTh, $ser, $tech, $dim, $yr]) {
                $existing = $this->db->table('artworks')->where('artwork_code', $code)->get()->getRowArray();
                if ($existing) {
                    $artworkIds[$code] = (int) $existing['id'];
                    continue;
                }
                $ok = $this->db->table('artworks')->insert([
                    'artwork_code'   => $code,
                    'artist_id'      => $narongchaiId,
                    'title_en'       => $tEn,
                    'title_th'       => $tTh,
                    'series_theme'   => $ser,
                    'medium_tech'    => $tech,
                    'dimensions'     => $dim,
                    'year_label'     => $yr,
                    'price_usd'      => null,
                    'currency'       => 'USD',
                    'is_price_tbc'   => 1,
                    'status'         => 'available',
                    'is_published'   => 1,
                    'show_in_shop'   => 1,
                    'is_demo_sample' => 0,
                    'display_order'  => $idx + 1,
                    'created_by'     => $actorId,
                    'created_at'     => $now,
                    'updated_by'     => null,
                    'updated_at'     => null,
                ]);
                if ($ok === false) {
                    throw new \RuntimeException("Failed to insert artwork: $code");
                }
                $awId = (int) $this->db->insertID();
                $artworkIds[$code] = $awId;
                $this->recordProvenance($batchUid, 'artwork', $code, $awId, $now, $actorId, 'Seeded from data.js works[]');
            }

            // 2. Exhibition EXH-01 (from DEFAULT_EXHIBITIONS in main.js)
            $exh = $this->db->table('exhibitions')->where('exhibition_code', 'EXH-01')->get()->getRowArray();
            if ($exh) {
                $exhId = (int) $exh['id'];
            } else {
                $ok = $this->db->table('exhibitions')->insert([
                    'exhibition_code'      => 'EXH-01',
                    'slug'                 => 'stillness-at-sansai',
                    'title_en'             => 'Stillness at Sansai',
                    'title_th'             => 'ความสงบ ณ สันทราย',
                    'lead_artist_id'       => $narongchaiId,
                    'venue'                => 'Space No. 01: Sansai Art Space',
                    'date_range_label'     => 'Current Exhibition',
                    'is_published'         => 1,
                    'currently_exhibiting' => 1,
                    'display_order'        => 1,
                    'created_by'           => $actorId,
                    'created_at'           => $now,
                    'updated_by'           => null,
                    'updated_at'           => null,
                ]);
                if ($ok === false) {
                    throw new \RuntimeException('Failed to insert exhibition EXH-01');
                }
                $exhId = (int) $this->db->insertID();
                $this->recordProvenance($batchUid, 'exhibition', 'EXH-01', $exhId, $now, $actorId, 'Seeded from DEFAULT_EXHIBITIONS');
            }

            foreach ($artworkIds as $ord => $awId) {
                $link = $this->db->table('exhibition_artworks')
                    ->where(['exhibition_id' => $exhId, 'artwork_id' => $awId])
                    ->get()->getRowArray();
                if (! $link) {
                    $okLink = $this->db->table('exhibition_artworks')->insert([
                        'exhibition_id' => $exhId,
                        'artwork_id'    => $awId,
                        'display_order' => array_search($ord, array_keys($artworkIds), true) + 1,
                        'created_by'    => $actorId,
                        'created_at'    => $now,
                    ]);
                    if ($okLink === false) {
                        throw new \RuntimeException('Failed to link exhibition artwork');
                    }
                }
            }

            // 3. Spaces (from DEFAULT_SPACES in main.js)
            $spaces = [
                ['space-01-sansai', '01', 'sansai', 'Sansai Art Space', 'Art · Heritage house · Garden', 'A midcentury Thai house turned gallery. Inaugural exhibition: Narongchai Pratummat.', 'Sansai, Chiang Mai', 1, 1],
                ['space-02', '02', 'space-02', 'Future Space 02', 'Wine & the table', 'A planned Space for wine, food and conversation.', 'Location TBC', 2, 0],
                ['space-03', '03', 'space-03', 'Future Space 03', 'Policy & ideas', 'A planned forum for public policy dialogues and labs.', 'Location TBC', 3, 0],
            ];
            foreach ($spaces as [$code, $no, $slug, $name, $theme, $short, $loc, $ord, $open]) {
                if (! $this->db->table('spaces')->where('space_code', $code)->get()->getRowArray()) {
                    $ok = $this->db->table('spaces')->insert([
                        'space_code'    => $code,
                        'space_no'      => $no,
                        'slug'          => $slug,
                        'name_en'       => $name,
                        'theme'         => $theme,
                        'short_desc_en' => $short,
                        'location'      => $loc,
                        'display_order' => $ord,
                        'is_open'       => $open,
                        'status'        => 'published',
                        'is_default'    => 1,
                        'created_by'    => $actorId,
                        'created_at'    => $now,
                        'updated_by'    => null,
                        'updated_at'    => null,
                    ]);
                    if ($ok === false) {
                        throw new \RuntimeException("Failed to insert space: $code");
                    }
                    $this->recordProvenance($batchUid, 'space', $code, (int) $this->db->insertID(), $now, $actorId, 'Seeded from DEFAULT_SPACES');
                }
            }

            // 4. Website Settings (Fail-closed defaults)
            if (! $this->db->table('website_settings')->where('setting_key', 'site_config_v1')->get()->getRowArray()) {
                $settingsJson = json_encode([
                    'currency'           => 'USD',
                    'integrationEnabled' => false,
                    'wineEnabled'        => false,
                    'wineEventsEnabled'  => false,
                    'wineAgeGateEnabled' => true,
                    'wineMinimumAge'     => 20,
                    'bankTransferEnabled'=> false,
                ], JSON_UNESCAPED_SLASHES);

                $ok = $this->db->table('website_settings')->insert([
                    'setting_key'    => 'site_config_v1',
                    'setting_json'   => $settingsJson,
                    'config_version' => 1,
                    'created_by'     => $actorId,
                    'created_at'     => $now,
                    'updated_by'     => null,
                    'updated_at'     => null,
                ]);
                if ($ok === false) {
                    throw new \RuntimeException('Failed to insert website_settings');
                }
            }

            if (getenv('SPACE_FORCE_P0_SEED_FAILURE') === '1') {
                throw new \RuntimeException('Forced P0 seeder failure for transaction rollback verification');
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                throw new \RuntimeException('Transaction status failed in Phase05bP0Seeder');
            }
            if (! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit Phase05bP0Seeder transaction');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    private function recordProvenance(string $batchUid, string $type, string $legacyId, int $targetId, string $now, int $actorId, string $note): void
    {
        $exists = $this->db->table('migration_provenance')->where([
            'source_system' => 'prototype_seed',
            'entity_type'   => $type,
            'legacy_id'     => $legacyId,
        ])->get()->getRowArray();
        if ($exists) {
            return;
        }
        $ok = $this->db->table('migration_provenance')->insert([
            'batch_uid'     => $batchUid,
            'source_system' => 'prototype_seed',
            'entity_type'   => $type,
            'legacy_id'     => $legacyId,
            'target_id'     => $targetId,
            'imported_at'   => $now,
            'imported_by'   => $actorId,
            'metadata_note' => $note,
        ]);
        if ($ok === false) {
            throw new \RuntimeException("Failed to insert provenance for $type/$legacyId");
        }
    }
}

<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ArtistsSliceSeeder extends Seeder
{
    public function run(): void
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start ArtistsSliceSeeder transaction');
        }

        try {
            $shared = new SharedFoundationSeeder($this->config, $this->db);
            $shared->run();

            $actor = $this->db->table('users')->where('actor_code', 'sys-migration')->get()->getRowArray();
            if (! $actor) {
                throw new \RuntimeException('Missing sys-migration actor after SharedFoundationSeeder');
            }
            $actorId = (int) $actor['id'];
            $now = gmdate('Y-m-d H:i:s') . '.000000';
            $batchUid = 'seed-p05a-artists-v1';

            $artists = [
                [
                    'artist_code'    => 'art-narongchai',
                    'slug'           => 'narongchai-pratummat',
                    'name_en'        => 'Narongchai Pratummat',
                    'name_th'        => 'นรงค์ชัย ประทุมมาตย์',
                    'based_in'       => 'Chiang Mai, Thailand',
                    'short_bio_en'   => 'Resident artist at Space No. 01: Sansai Art Space, Chiang Mai.',
                    'is_published'   => 1,
                    'show_in_shop'   => 1,
                    'is_demo_sample' => 0,
                    'display_order'  => 1,
                ],
                [
                    'artist_code'    => 'art-demo-02',
                    'slug'           => 'demo-artist-02',
                    'name_en'        => 'Demo Artist 02',
                    'name_th'        => 'ศิลปินสาธิต 02',
                    'specialty'      => 'Ceramic & Mineral Pigment',
                    'based_in'       => 'Chiang Mai, Thailand',
                    'artistic_style' => 'Contemporary Ceramic & Earthen Relief',
                    'short_bio_en'   => 'Sample profile for Demo Artist 02 exploring northern stoneware and mineral pigments.',
                    'short_bio_th'   => 'ประวัติตัวอย่างของศิลปินสาธิต 02 ผู้สร้างสรรค์งานเซรามิกและสีแร่ธรรมชาติ',
                    'statement_en'   => 'Sample artist statement: working with local earth, ash glazes, and quiet tactile forms.',
                    'is_published'   => 0,
                    'show_in_shop'   => 0,
                    'is_demo_sample' => 1,
                    'display_order'  => 2,
                ],
                [
                    'artist_code'    => 'art-demo-03',
                    'slug'           => 'demo-artist-03',
                    'name_en'        => 'Demo Artist 03',
                    'name_th'        => 'ศิลปินสาธิต 03',
                    'specialty'      => 'Architectural Ink & Textile',
                    'based_in'       => 'Chiang Mai, Thailand',
                    'artistic_style' => 'Minimalist Ink & Natural Indigo',
                    'short_bio_en'   => 'Sample profile for Demo Artist 03 focusing on architectural ink lines and natural indigo textiles.',
                    'short_bio_th'   => 'ประวัติตัวอย่างของศิลปินสาธิต 03 ผู้ศึกษาเส้นสายสถาปัตยกรรมล้านนาและผ้าย้อมครามธรรมชาติ',
                    'statement_en'   => 'Sample artist statement: translating timber proportions and handwoven rhythm onto paper and cloth.',
                    'is_published'   => 0,
                    'show_in_shop'   => 0,
                    'is_demo_sample' => 1,
                    'display_order'  => 3,
                ],
            ];

            foreach ($artists as $row) {
                $existing = $this->db->table('artists')->where('artist_code', $row['artist_code'])->get()->getRowArray();
                if ($existing) {
                    continue;
                }

                $ok = $this->db->table('artists')->insert($row + [
                    'legacy_updated_at_raw' => null,
                    'created_by'            => $actorId,
                    'created_at'            => $now,
                    'updated_by'            => null,
                    'updated_at'            => null,
                ]);
                if ($ok === false) {
                    throw new \RuntimeException('Failed to insert artist: ' . $row['artist_code']);
                }
                $artistId = (int) $this->db->insertID();

                $prov = $this->db->table('migration_provenance')->where([
                    'source_system' => 'prototype_seed',
                    'entity_type'   => 'artist',
                    'legacy_id'     => $row['artist_code'],
                ])->get()->getRowArray();

                if (! $prov) {
                    $okProv = $this->db->table('migration_provenance')->insert([
                        'batch_uid'     => $batchUid,
                        'source_system' => 'prototype_seed',
                        'entity_type'   => 'artist',
                        'legacy_id'     => $row['artist_code'],
                        'target_id'     => $artistId,
                        'imported_at'   => $now,
                        'imported_by'   => $actorId,
                        'metadata_note' => 'Seeded from DEFAULT_ARTISTS; original creation timestamp not present in prototype',
                    ]);
                    if ($okProv === false) {
                        throw new \RuntimeException('Failed to insert provenance: ' . $row['artist_code']);
                    }
                }
            }

            if (getenv('SPACE_FORCE_SEED_FAILURE') === '1') {
                throw new \RuntimeException('Forced seeder failure for transaction rollback verification');
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                throw new \RuntimeException('Transaction status failed in ArtistsSliceSeeder');
            }
            if (! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit ArtistsSliceSeeder transaction');
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}

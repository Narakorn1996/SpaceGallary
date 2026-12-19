<?php

namespace App\Services;

/**
 * Website Settings Service (SG-CI4-P06B.1 — P06B-F01 & P06B-F02).
 * Single canonical record: `site_config_v1` with camelCase JSON contract.
 * Enforces fail-closed invariants: currency=USD, integrationEnabled=false,
 * wineEnabled=false, wineEventsEnabled=false, bankTransferEnabled=false.
 */
class WebsiteSettingsService extends AbstractEntityService
{
    public const PRIMARY_KEY = 'site_config_v1';

    /**
     * @return array<string, mixed>
     */
    public function getConfig(): array
    {
        $row = $this->db->table('website_settings')->where('setting_key', self::PRIMARY_KEY)->get()->getRowArray();
        if (! $row) {
            return [
                'setting_key'    => self::PRIMARY_KEY,
                'config_version' => 1,
                'version_token'  => '',
                'settings'       => $this->failClosedDefaults(),
            ];
        }
        $decoded = json_decode((string) $row['setting_json'], true);
        if (! is_array($decoded)) {
            $decoded = [];
        }

        return [
            'setting_key'    => $row['setting_key'],
            'config_version' => (int) $row['config_version'],
            'version_token'  => self::versionToken($row, 'setting_key'),
            'created_at'     => $row['created_at'],
            'updated_at'     => $row['updated_at'],
            'settings'       => $this->enforceFailClosed(array_merge($this->failClosedDefaults(), $decoded)),
        ];
    }

    /**
     * Enforce mandatory fail-closed invariants on BOTH read and write (CF-02),
     * and strip legacy contradictory snake_case keys.
     *
     * @param array<string, mixed> $settings
     * @return array<string, mixed>
     */
    private function enforceFailClosed(array $settings): array
    {
        foreach (['wine_mode_enabled', 'payment_integration_enabled', 'bank_transfer_enabled', 'site_title', 'contact_email', 'contact_phone', 'default_locale'] as $legacyKey) {
            unset($settings[$legacyKey]);
        }
        $settings['currency']            = 'USD';
        $settings['integrationEnabled']  = false;
        $settings['wineEnabled']         = false;
        $settings['wineEventsEnabled']   = false;
        $settings['wineAgeGateEnabled']  = true;
        $settings['wineMinimumAge']      = max(20, (int) ($settings['wineMinimumAge'] ?? 20));
        $settings['bankTransferEnabled'] = false;

        return $settings;
    }

    /**
     * @param array<string, mixed> $input
     * @return array{config: array<string, mixed>, changed: bool}
     */
    public function updateConfig(array $input, int $actorId, ?string $expectedToken = null, bool $requireToken = true): array
    {
        if (! $this->db->transBegin()) {
            throw new \RuntimeException('Failed to start website_settings transaction.');
        }
        try {
            $current = $this->db->query('SELECT * FROM website_settings WHERE setting_key = ? FOR UPDATE', [self::PRIMARY_KEY])->getRowArray();
            if (! $current) {
                throw new \RuntimeException('Website settings record (' . self::PRIMARY_KEY . ') not found.');
            }
            $this->assertVersionToken($current, $expectedToken, $requireToken, 'setting_key');

            $curJson = json_decode((string) $current['setting_json'], true);
            if (! is_array($curJson)) {
                $curJson = [];
            }
            $newSettings = array_merge($this->failClosedDefaults(), $curJson);

            // Explicit compatibility mapping: accept snake_case or camelCase inputs, persist canonical camelCase
            $fieldMap = [
                'siteTitle'     => ['siteTitle', 'site_title'],
                'contactEmail'  => ['contactEmail', 'contact_email'],
                'contactPhone'  => ['contactPhone', 'contact_phone'],
                'defaultLocale' => ['defaultLocale', 'default_locale'],
            ];
            foreach ($fieldMap as $canonical => $aliases) {
                foreach ($aliases as $alias) {
                    if (array_key_exists($alias, $input)) {
                        $newSettings[$canonical] = trim((string) $input[$alias]);
                        break;
                    }
                }
            }

            $newSettings = $this->enforceFailClosed($newSettings);

            $encodedNew = json_encode($newSettings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($encodedNew === (string) $current['setting_json']) {
                $this->db->transCommit();
                return ['config' => $this->getConfig(), 'changed' => false];
            }

            $now = AuditService::utcNow();
            $nextVer = ((int) $current['config_version']) + 1;
            if ($this->db->table('website_settings')->where('setting_key', self::PRIMARY_KEY)->update([
                'setting_json'   => $encodedNew,
                'config_version' => $nextVer,
                'updated_by'     => $actorId,
                'updated_at'     => $now,
            ]) === false) {
                $err = $this->db->error();
                throw new \RuntimeException("Failed to update website_settings ({$err['code']}): {$err['message']}");
            }

            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'settings',
                'entity_type' => 'website_settings',
                'entity_id'   => self::PRIMARY_KEY,
                'action'      => 'update',
                'old_values'  => ['config_version' => (int) $current['config_version']],
                'new_values'  => ['config_version' => $nextVer],
            ]);
            if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                $this->db->transRollback();
                throw new \RuntimeException('Failed to commit website_settings update.');
            }

            return ['config' => $this->getConfig(), 'changed' => true];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function failClosedDefaults(): array
    {
        return [
            'currency'            => 'USD',
            'integrationEnabled'  => false,
            'wineEnabled'         => false,
            'wineEventsEnabled'   => false,
            'wineAgeGateEnabled'  => true,
            'wineMinimumAge'      => 20,
            'bankTransferEnabled' => false,
            'siteTitle'           => 'The Space',
            'defaultLocale'       => 'en',
            'contactEmail'        => '',
            'contactPhone'        => '',
        ];
    }
}

<?php

namespace App\Services;

/**
 * Website Settings Service (SG-CI4-P06B.1 / Batch A #2 Parity).
 * Single canonical record: `site_config_v1` with camelCase JSON contract.
 * Enforces fail-closed invariants on BOTH READ and WRITE:
 *   currency=USD, integrationEnabled=false, wineEnabled=false,
 *   wineEventsEnabled=false, wineOnlineSalesEnabled=false, bankTransferEnabled=false.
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
            'settings'       => $this->enforceFailClosed($this->mergeDefaults($decoded)),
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

        $settings['currency']               = 'USD';
        $settings['integrationEnabled']     = false;
        $settings['wineEnabled']            = false;
        $settings['wineEventsEnabled']      = false;
        $settings['wineOnlineSalesEnabled'] = false;
        $settings['wineAgeGateEnabled']     = true;
        $settings['wineMinimumAge']         = max(20, min(99, (int) ($settings['wineMinimumAge'] ?? 20)));
        $settings['bankTransferEnabled']    = false;

        // Normalize nested socialMedia structure
        $social = is_array($settings['socialMedia'] ?? null) ? $settings['socialMedia'] : [];
        $fb = is_array($social['facebook'] ?? null) ? $social['facebook'] : [];
        $ig = is_array($social['instagram'] ?? null) ? $social['instagram'] : [];
        $settings['socialMedia'] = [
            'facebook' => [
                'enabled' => ! empty($fb['enabled']) && $this->isValidHttpsUrl((string) ($fb['url'] ?? '')),
                'url'     => $this->isValidHttpsUrl((string) ($fb['url'] ?? '')) ? trim((string) $fb['url']) : '',
            ],
            'instagram' => [
                'enabled' => ! empty($ig['enabled']) && $this->isValidHttpsUrl((string) ($ig['url'] ?? '')),
                'url'     => $this->isValidHttpsUrl((string) ($ig['url'] ?? '')) ? trim((string) $ig['url']) : '',
            ],
            'showInNewsletter' => array_key_exists('showInNewsletter', $social) ? (bool) $social['showInNewsletter'] : true,
        ];

        // Normalize nested payment structure (fail-closed: integrationEnabled & bankTransfer locked false)
        $pay = is_array($settings['payment'] ?? null) ? $settings['payment'] : [];
        $methods = is_array($pay['methods'] ?? null) ? $pay['methods'] : [];
        $bt = is_array($pay['bankTransferDetails'] ?? null) ? $pay['bankTransferDetails'] : [];
        $settings['payment'] = [
            'methods' => [
                'card'         => array_key_exists('card', $methods) ? (bool) $methods['card'] : true,
                'paypal'       => array_key_exists('paypal', $methods) ? (bool) $methods['paypal'] : true,
                'stripe'       => array_key_exists('stripe', $methods) ? (bool) $methods['stripe'] : true,
                'bankTransfer' => false,
            ],
            'bankTransferDetails' => [
                'bankName'      => trim((string) ($bt['bankName'] ?? '')),
                'accountHolder' => trim((string) ($bt['accountHolder'] ?? '')),
                'accountNumber' => trim((string) ($bt['accountNumber'] ?? '')),
                'branch'        => trim((string) ($bt['branch'] ?? '')),
                'swift'         => trim((string) ($bt['swift'] ?? '')),
                'instructions'  => trim((string) ($bt['instructions'] ?? '')),
            ],
        ];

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
            $newSettings = $this->mergeDefaults($curJson);
            $section = trim((string) ($input['settings_section'] ?? 'all'));

            if ($section === 'reset_wine') {
                $newSettings['wineEnabled']            = false;
                $newSettings['wineEventsEnabled']      = false;
                $newSettings['wineAgeGateEnabled']     = true;
                $newSettings['wineMinimumAge']         = 20;
                $newSettings['wineOnlineSalesEnabled'] = false;
            } elseif ($section === 'reset_payment') {
                $newSettings['bankTransferEnabled'] = false;
                $newSettings['payment'] = $this->defaultPaymentSettings();
            } else {
                // Wine compliance (minimum age only; locked booleans remain fail-closed)
                if (array_key_exists('wineMinimumAge', $input) || array_key_exists('cfg-min-age', $input)) {
                    $rawAge = (int) ($input['wineMinimumAge'] ?? $input['cfg-min-age'] ?? 20);
                    if ($rawAge < 20 || $rawAge > 99) {
                        throw new \InvalidArgumentException('Minimum age must be between 20 and 99.');
                    }
                    $newSettings['wineMinimumAge'] = $rawAge;
                }

                // Social Media section
                if ($section === 'social' || $section === 'all') {
                    if (array_key_exists('cfg-fb-url', $input) || array_key_exists('cfg-ig-url', $input) || array_key_exists('social_submitted', $input)) {
                        $fbUrl = trim((string) ($input['cfg-fb-url'] ?? ''));
                        $igUrl = trim((string) ($input['cfg-ig-url'] ?? ''));
                        $fbEn  = ! empty($input['cfg-fb-enabled']);
                        $igEn  = ! empty($input['cfg-ig-enabled']);

                        if ($fbUrl !== '' && ! $this->isValidHttpsUrl($fbUrl)) {
                            throw new \InvalidArgumentException('Facebook URL must start with https://');
                        }
                        if ($igUrl !== '' && ! $this->isValidHttpsUrl($igUrl)) {
                            throw new \InvalidArgumentException('Instagram URL must start with https://');
                        }
                        if ($fbEn && $fbUrl === '') {
                            throw new \InvalidArgumentException('Facebook URL is required when Facebook is enabled.');
                        }
                        if ($igEn && $igUrl === '') {
                            throw new \InvalidArgumentException('Instagram URL is required when Instagram is enabled.');
                        }

                        $newSettings['socialMedia'] = [
                            'facebook'         => ['enabled' => $fbEn, 'url' => $fbUrl],
                            'instagram'        => ['enabled' => $igEn, 'url' => $igUrl],
                            'showInNewsletter' => ! empty($input['cfg-social-show']),
                        ];
                    }
                }

                // Payment Methods section (bankTransfer remains fail-closed false)
                if ($section === 'payment' || $section === 'all') {
                    if (array_key_exists('payment_submitted', $input)) {
                        $newSettings['payment'] = [
                            'methods' => [
                                'card'         => ! empty($input['cfg-pm-card']),
                                'paypal'       => ! empty($input['cfg-pm-paypal']),
                                'stripe'       => ! empty($input['cfg-pm-stripe']),
                                'bankTransfer' => false,
                            ],
                            'bankTransferDetails' => [
                                'bankName'      => mb_substr(trim((string) ($input['cfg-bt-bank-name'] ?? '')), 0, 120),
                                'accountHolder' => mb_substr(trim((string) ($input['cfg-bt-account-holder'] ?? '')), 0, 160),
                                'accountNumber' => mb_substr(trim((string) ($input['cfg-bt-account-number'] ?? '')), 0, 64),
                                'branch'        => mb_substr(trim((string) ($input['cfg-bt-branch'] ?? '')), 0, 120),
                                'swift'         => mb_substr(trim((string) ($input['cfg-bt-swift'] ?? '')), 0, 32),
                                'instructions'  => mb_substr(trim((string) ($input['cfg-bt-instructions'] ?? '')), 0, 1000),
                            ],
                        ];
                    }
                }

                // Back-compat alias mapping for existing automated tests (P06B-F01/F02)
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
            }

            $newSettings = $this->enforceFailClosed($newSettings);
            $encodedNew  = json_encode($newSettings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            if ($encodedNew === (string) $current['setting_json']) {
                $this->db->transCommit();
                return ['config' => $this->getConfig(), 'changed' => false];
            }

            $now     = AuditService::utcNow();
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
                'action'      => $section === 'reset_wine' || $section === 'reset_payment' ? $section : 'update',
                'old_values'  => ['config_version' => (int) $current['config_version']],
                'new_values'  => ['config_version' => $nextVer, 'section' => $section],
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

    private function isValidHttpsUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || ! str_starts_with(strtolower($url), 'https://')) {
            return false;
        }
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * @param array<string, mixed> $decoded
     * @return array<string, mixed>
     */
    private function mergeDefaults(array $decoded): array
    {
        $defaults = $this->failClosedDefaults();
        $merged   = array_merge($defaults, $decoded);

        $merged['socialMedia'] = array_merge(
            $defaults['socialMedia'],
            is_array($decoded['socialMedia'] ?? null) ? $decoded['socialMedia'] : []
        );
        $merged['payment'] = array_merge(
            $defaults['payment'],
            is_array($decoded['payment'] ?? null) ? $decoded['payment'] : []
        );
        $merged['payment']['methods'] = array_merge(
            $defaults['payment']['methods'],
            is_array($decoded['payment']['methods'] ?? null) ? $decoded['payment']['methods'] : []
        );
        $merged['payment']['bankTransferDetails'] = array_merge(
            $defaults['payment']['bankTransferDetails'],
            is_array($decoded['payment']['bankTransferDetails'] ?? null) ? $decoded['payment']['bankTransferDetails'] : []
        );

        return $merged;
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultPaymentSettings(): array
    {
        return [
            'methods' => [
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
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function failClosedDefaults(): array
    {
        return [
            'currency'               => 'USD',
            'integrationEnabled'     => false,
            'wineEnabled'            => false,
            'wineEventsEnabled'      => false,
            'wineAgeGateEnabled'     => true,
            'wineMinimumAge'         => 20,
            'wineOnlineSalesEnabled' => false,
            'bankTransferEnabled'    => false,
            'socialMedia'            => [
                'facebook'         => ['enabled' => false, 'url' => ''],
                'instagram'        => ['enabled' => false, 'url' => ''],
                'showInNewsletter' => true,
            ],
            'payment'                => $this->defaultPaymentSettings(),
        ];
    }
}

<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;

/**
 * Shared Base Service for P0 Entities (SG-CI4-P06B).
 * Provides deterministic version tokens, slug normalization, and transaction guards.
 */
abstract class AbstractEntityService
{
    protected ConnectionInterface $db;
    protected AuditService $audit;

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->audit = new AuditService();
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function versionToken(array $row, string $pkCol = 'id'): string
    {
        $pk      = (string) ($row[$pkCol] ?? '');
        $created = (string) ($row['created_at'] ?? '');
        $updated = (string) ($row['updated_at'] ?? 'NULL');
        if ($updated === '') {
            $updated = 'NULL';
        }

        return hash('sha256', $pk . '|' . $created . '|' . $updated);
    }

    protected function assertVersionToken(array $current, ?string $providedToken, bool $required = true, string $pkCol = 'id'): void
    {
        $provided = trim((string) ($providedToken ?? ''));
        if ($required && $provided === '') {
            throw new \RuntimeException('CONFLICT: Missing concurrency version token. Reload before saving.');
        }
        if ($provided !== '') {
            $actual = self::versionToken($current, $pkCol);
            if (! hash_equals($actual, $provided)) {
                throw new \RuntimeException('CONFLICT: Record was modified by another session. Reload before saving.');
            }
        }
    }

    protected function normalizeSlug(string $raw): string
    {
        $s = strtolower(trim($raw));
        $s = preg_replace('/[^a-z0-9-]+/', '-', $s) ?? '';

        return trim($s, '-');
    }

    protected function strOrNull(array $input, string $key): ?string
    {
        if (! array_key_exists($key, $input)) {
            return null;
        }
        $v = trim((string) $input[$key]);

        return $v === '' ? null : $v;
    }

    protected function boolInt(mixed $val): int
    {
        return ($val === true || $val === 1 || $val === '1' || $val === 'on' || $val === 'true') ? 1 : 0;
    }
}

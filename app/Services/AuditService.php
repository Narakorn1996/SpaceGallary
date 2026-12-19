<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;

/**
 * Central Audit Service (SG-CI4-P06A).
 * Records redacted, UTC-timestamped audit_logs within the caller's DB transaction.
 */
class AuditService
{
    private static ?string $correlationId = null;

    private const SENSITIVE_KEYS = [
        'password',
        'password_hash',
        'token',
        'secret',
        'csrf_test_name',
        'api_key',
        'authorization',
    ];

    public static function getCorrelationId(): string
    {
        if (self::$correlationId === null) {
            self::$correlationId = bin2hex(random_bytes(16));
        }

        return self::$correlationId;
    }

    public static function utcNow(): string
    {
        $dt = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));

        return $dt->format('Y-m-d H:i:s.u');
    }

    /**
     * Returns only keys whose values actually changed (supports No-op Update detection).
     *
     * @param array<string, mixed> $old
     * @param array<string, mixed> $new
     * @param list<string>         $fields
     *
     * @return array{old: array<string, mixed>, new: array<string, mixed>}
     */
    public function diffFields(array $old, array $new, array $fields): array
    {
        $oldDiff = [];
        $newDiff = [];
        foreach ($fields as $f) {
            if (! array_key_exists($f, $new)) {
                continue;
            }
            $ov = $old[$f] ?? null;
            $nv = $new[$f];
            if ((string) $ov !== (string) $nv || ($ov === null) !== ($nv === null)) {
                $oldDiff[$f] = $ov;
                $newDiff[$f] = $nv;
            }
        }

        return ['old' => $oldDiff, 'new' => $newDiff];
    }

    /**
     * Insert an audit_logs row using the provided DB connection (fails loudly so caller rolls back).
     *
     * @param array{
     *   actor_id?: int|null,
     *   actor_type: string,
     *   module: string,
     *   entity_type: string,
     *   entity_id: string,
     *   action: string,
     *   old_values?: array<string, mixed>|null,
     *   new_values?: array<string, mixed>|null,
     *   transaction_id?: string|null,
     *   source_provenance?: string
     * } $event
     */
    public function record(ConnectionInterface $db, array $event): void
    {
        if (getenv('SPACE_FORCE_AUDIT_FAIL') === '1' && $db->database === 'space_gallery_test') {
            throw new \RuntimeException('Forced audit_logs failure (DBA-16 test)');
        }
        $oldJson = isset($event['old_values']) ? json_encode($this->redact($event['old_values']), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        $newJson = isset($event['new_values']) ? json_encode($this->redact($event['new_values']), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;

        $ok = $db->table('audit_logs')->insert([
            'actor_id'          => $event['actor_id'] ?? null,
            'actor_type'        => $event['actor_type'],
            'module'            => $event['module'],
            'entity_type'       => $event['entity_type'],
            'entity_id'         => $event['entity_id'],
            'action'            => $event['action'],
            'event_timestamp'   => self::utcNow(),
            'old_values'        => $oldJson,
            'new_values'        => $newJson,
            'correlation_id'    => self::getCorrelationId(),
            'transaction_id'    => $event['transaction_id'] ?? bin2hex(random_bytes(16)),
            'source_provenance' => $event['source_provenance'] ?? 'ci4_app',
        ]);

        if ($ok === false) {
            throw new \RuntimeException('Mandatory audit_logs insert failed');
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function redact(array $data): array
    {
        $out = [];
        foreach ($data as $k => $v) {
            $lk = strtolower((string) $k);
            $isSensitive = false;
            foreach (self::SENSITIVE_KEYS as $sk) {
                if (str_contains($lk, $sk)) {
                    $isSensitive = true;
                    break;
                }
            }
            if ($isSensitive) {
                $out[$k] = '[REDACTED]';
            } elseif (is_array($v)) {
                $out[$k] = $this->redact($v);
            } else {
                $out[$k] = $v;
            }
        }

        return $out;
    }
}

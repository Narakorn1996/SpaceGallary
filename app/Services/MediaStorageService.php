<?php

namespace App\Services;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Shared Private Media Storage Service (SG-CI4-P06A).
 * Enforces finfo MIME sniffing (JPEG/PNG/WebP), per-file limits (80 MiB Artwork,
 * 50 MiB default), SHA-256, private writable/uploads/media/ storage, and
 * reference-safe deletion.
 */
class MediaStorageService
{
    public const ARTWORK_MAX_BYTES       = 83886080; // 80 MiB per file (Artwork only)
    public const DEFAULT_IMAGE_MAX_BYTES = 52428800; // 50 MiB per file (all other modules)
    public const MAX_BYTES               = self::DEFAULT_IMAGE_MAX_BYTES;

    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    private ConnectionInterface $db;
    private AuditService $audit;

    public function __construct(?ConnectionInterface $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->audit = new AuditService();
    }

    /**
     * Store an uploaded image file safely inside private writable/uploads/media/.
     * Performs compensating file cleanup if DB or Audit INSERT fails.
     *
     * @return array<string, mixed>
     */
    public function storeUploadedFile(UploadedFile $file, int $actorId, string $visibility = 'private', ?int $maxBytes = null): array
    {
        $effectiveMax = ($maxBytes !== null && $maxBytes > 0) ? $maxBytes : self::DEFAULT_IMAGE_MAX_BYTES;
        $limitMb      = (int) round($effectiveMax / (1024 * 1024));
        $oversizeMsg  = "ไฟล์ภาพต้องมีขนาดไม่เกิน {$limitMb} MB";

        $uploadErr = $file->getError();
        if ($uploadErr !== UPLOAD_ERR_OK) {
            throw new \InvalidArgumentException(match ($uploadErr) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => $oversizeMsg . ' (ถูกจำกัดโดยค่า PHP/เซิร์ฟเวอร์)',
                UPLOAD_ERR_PARTIAL                        => 'อัปโหลดไฟล์ไม่สมบูรณ์ กรุณาลองใหม่อีกครั้ง',
                UPLOAD_ERR_NO_FILE                        => 'กรุณาเลือกไฟล์ภาพก่อนอัปโหลด',
                default                                   => 'เกิดข้อผิดพลาดในการอัปโหลดไฟล์ (code: ' . $uploadErr . ')',
            });
        }
        if (! $file->isValid() || $file->hasMoved()) {
            throw new \InvalidArgumentException('Invalid or already-moved upload.');
        }
        $size = (int) $file->getSize();
        if ($size <= 0) {
            throw new \InvalidArgumentException('ไฟล์ภาพต้องมีขนาดมากกว่า 0 ไบต์');
        }
        if ($size > $effectiveMax) {
            throw new \InvalidArgumentException($oversizeMsg);
        }

        $tmpPath = $file->getTempName();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        if (! isset(self::ALLOWED_MIMES[$mime])) {
            throw new \InvalidArgumentException('Unsupported file type. Only JPEG, PNG, and WebP are permitted.');
        }
        $ext = self::ALLOWED_MIMES[$mime];
        $sha256 = hash_file('sha256', $tmpPath);
        $origName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename((string) $file->getClientName())) ?: ('image.' . $ext);

        $subDir = gmdate('Y/m');
        $storageDir = WRITEPATH . 'uploads/media/' . $subDir;
        if (! is_dir($storageDir) && ! mkdir($storageDir, 0750, true) && ! is_dir($storageDir)) {
            throw new \RuntimeException('Failed to create private media storage directory.');
        }

        $randomName = bin2hex(random_bytes(16)) . '.' . $ext;
        $storageKey = 'media/' . $subDir . '/' . $randomName;
        $destPath = WRITEPATH . 'uploads/' . $storageKey;

        if (! $file->move($storageDir, $randomName)) {
            throw new \RuntimeException('Failed to write media file to private storage.');
        }

        $mediaUid = 'med-' . bin2hex(random_bytes(10));
        $now = AuditService::utcNow();
        $ownsTx = ($this->db->transDepth === 0);

        if ($ownsTx && ! $this->db->transBegin()) {
            @unlink($destPath);
            throw new \RuntimeException('Failed to start media transaction.');
        }

        try {
            $ok = $this->db->table('media_assets')->insert([
                'media_uid'         => $mediaUid,
                'storage_driver'    => 'local_private',
                'storage_key'       => $storageKey,
                'original_filename' => substr($origName, 0, 255),
                'mime_type'         => $mime,
                'byte_size'         => $size,
                'sha256_hash'       => $sha256,
                'visibility'        => $visibility === 'public' ? 'public' : 'private',
                'uploaded_by'       => $actorId,
                'created_by'        => $actorId,
                'created_at'        => $now,
                'updated_by'        => null,
                'updated_at'        => null,
            ]);
            if ($ok === false) {
                throw new \RuntimeException('Failed to insert media_assets row.');
            }
            $id = (int) $this->db->insertID();

            $this->audit->record($this->db, [
                'actor_id'    => $actorId,
                'actor_type'  => 'admin_user',
                'module'      => 'media',
                'entity_type' => 'media_assets',
                'entity_id'   => $mediaUid,
                'action'      => 'upload',
                'new_values'  => ['media_uid' => $mediaUid, 'mime_type' => $mime, 'byte_size' => $size, 'sha256_hash' => $sha256],
            ]);

            if ($ownsTx) {
                if ($this->db->transStatus() === false || ! $this->db->transCommit()) {
                    $this->db->transRollback();
                    throw new \RuntimeException('Failed to commit media transaction.');
                }
            }

            return $this->db->table('media_assets')->where('id', $id)->get()->getRowArray();
        } catch (\Throwable $e) {
            if ($ownsTx) {
                $this->db->transRollback();
            }
            if (is_file($destPath) && ! unlink($destPath)) {
                log_message('error', 'MediaStorageService compensating cleanup failed for file: ' . $destPath);
            }
            throw $e;
        }
    }

    public function isMediaReferenced(int $mediaId): bool
    {
        $checks = [
            ['artists', 'portrait_media_id'],
            ['artist_gallery_images', 'media_id'],
            ['artworks', 'main_media_id'],
            ['artwork_images', 'media_id'],
            ['exhibitions', 'cover_media_id'],
            ['journal_articles', 'cover_media_id'],
            ['journal_articles', 'og_media_id'],
            ['journal_images', 'media_id'],
            ['spaces', 'hero_media_id'],
            ['space_media', 'media_id'],
            ['website_content_sections', 'hero_media_id'],
        ];
        foreach ($checks as [$table, $col]) {
            if ($this->db->table($table)->where($col, $mediaId)->countAllResults() > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve safe physical file path if caller is authorized to view it.
     *
     * @return array{path: string, mime: string, filename: string}|null
     */
    public function resolveForServing(string $mediaUid, bool $isAdmin): ?array
    {
        $row = $this->db->table('media_assets')->where('media_uid', $mediaUid)->get()->getRowArray();
        if (! $row) {
            return null;
        }

        if (! $isAdmin && ($row['visibility'] ?? 'private') !== 'public') {
            $mediaId = (int) $row['id'];
            $pubPortrait = $this->db->table('artists')
                ->where(['portrait_media_id' => $mediaId, 'is_published' => 1, 'is_archived' => 0])
                ->countAllResults() > 0;
            $pubGallery = $this->db->table('artist_gallery_images g')
                ->join('artists a', 'a.id = g.artist_id')
                ->where(['g.media_id' => $mediaId, 'g.is_published' => 1, 'a.is_published' => 1, 'a.is_archived' => 0])
                ->countAllResults() > 0;
            $pubArtwork = $this->db->table('artworks aw')
                ->join('artists a', 'a.id = aw.artist_id')
                ->where(['aw.main_media_id' => $mediaId, 'aw.is_published' => 1, 'a.is_published' => 1, 'a.is_archived' => 0])
                ->countAllResults() > 0;
            $pubArtworkImg = $this->db->table('artwork_images ai')
                ->join('artworks aw', 'aw.id = ai.artwork_id')
                ->where(['ai.media_id' => $mediaId, 'ai.is_published' => 1, 'aw.is_published' => 1])
                ->countAllResults() > 0;
            $pubExhibition = $this->db->table('exhibitions')
                ->where(['cover_media_id' => $mediaId, 'is_published' => 1])
                ->countAllResults() > 0;
            $pubSpace = $this->db->table('spaces')
                ->where(['hero_media_id' => $mediaId, 'status' => 'published'])
                ->countAllResults() > 0;
            $pubSpaceGallery = $this->db->table('space_media sm')
                ->join('spaces s', 's.id = sm.space_id')
                ->where(['sm.media_id' => $mediaId, 's.status' => 'published'])
                ->countAllResults() > 0;
            $pubJournal = $this->db->table('journal_articles')
                ->where(['status' => 'published'])
                ->groupStart()->where('cover_media_id', $mediaId)->orWhere('og_media_id', $mediaId)->groupEnd()
                ->countAllResults() > 0;
            $pubJournalImg = $this->db->table('journal_images ji')
                ->join('journal_articles ja', 'ja.id = ji.article_id')
                ->where(['ji.media_id' => $mediaId, 'ji.is_published' => 1, 'ja.status' => 'published'])
                ->countAllResults() > 0;
            $pubContent = $this->db->table('website_content_sections')
                ->where(['hero_media_id' => $mediaId, 'status' => 'published'])
                ->countAllResults() > 0;
            if (! $pubPortrait && ! $pubGallery && ! $pubArtwork && ! $pubArtworkImg && ! $pubExhibition && ! $pubSpace && ! $pubSpaceGallery && ! $pubJournal && ! $pubJournalImg && ! $pubContent) {
                return null;
            }
        }

        $key = (string) $row['storage_key'];
        if (str_contains($key, '..') || ! str_starts_with($key, 'media/')) {
            return null;
        }
        $fullPath = realpath(WRITEPATH . 'uploads/' . $key);
        $baseDir = realpath(WRITEPATH . 'uploads/media');
        if ($fullPath === false || $baseDir === false || ! str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) || ! is_file($fullPath)) {
            return null;
        }

        return [
            'path'     => $fullPath,
            'mime'     => (string) $row['mime_type'],
            'filename' => (string) $row['original_filename'],
        ];
    }
}

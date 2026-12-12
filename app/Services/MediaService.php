<?php

declare(strict_types=1);

namespace Yserf\Services;

use PDO;
use RuntimeException;
use Yserf\Core\App;
use Yserf\Security;

final class MediaService
{
    private const MAX_BYTES = 4194304; // 4 MB
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function upload(PDO $pdo, array $file, array $meta, int $userId): array
    {
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Please select a valid image file to upload.', 422);
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new RuntimeException('Image size must be between 1 byte and 4 MB.', 422);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpPath) && !is_file($tmpPath)) {
            throw new RuntimeException('Invalid uploaded file source.', 400);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        if (!isset(self::ALLOWED_MIMES[$mime])) {
            throw new RuntimeException('Only JPG, PNG, and WebP images are permitted.', 422);
        }

        if (@getimagesize($tmpPath) === false) {
            throw new RuntimeException('Uploaded file is not a valid image.', 422);
        }

        $category = preg_replace('/[^a-z0-9_-]/', '', strtolower((string) ($meta['category'] ?? 'general'))) ?: 'general';
        $ext = self::ALLOWED_MIMES[$mime];
        $filename = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

        $baseDir = App::get()->baseDir();
        $relDir = 'assets/uploads/media/' . $category;
        $absDir = $baseDir . '/public/' . $relDir;
        if (!is_dir($absDir) && !mkdir($absDir, 0755, true) && !is_dir($absDir)) {
            throw new RuntimeException('Unable to prepare media upload directory.', 500);
        }

        $relPath = $relDir . '/' . $filename;
        $absPath = $baseDir . '/public/' . $relPath;
        if (is_uploaded_file($tmpPath)) {
            $moved = move_uploaded_file($tmpPath, $absPath);
        } else {
            $moved = copy($tmpPath, $absPath);
        }
        if (!$moved) {
            throw new RuntimeException('Failed to store uploaded media file.', 500);
        }

        $titleEn = Security::cleanText((string) ($meta['title_en'] ?? pathinfo((string) ($file['name'] ?? 'image'), PATHINFO_FILENAME)), 190);
        $titleHi = Security::cleanText((string) ($meta['title_hi'] ?? ''), 190);
        $altEn = Security::cleanText((string) ($meta['alt_text_en'] ?? $titleEn), 255);
        $altHi = Security::cleanText((string) ($meta['alt_text_hi'] ?? $titleHi), 255);

        $stmt = $pdo->prepare(
            'INSERT INTO media_library (title_en, title_hi, alt_text_en, alt_text_hi, category, file_path, mime_type, file_size, uploaded_by, is_system)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)'
        );
        $stmt->execute([$titleEn, $titleHi ?: null, $altEn, $altHi ?: null, $category, $relPath, $mime, $size, $userId]);
        $mediaId = (int) $pdo->lastInsertId();

        AuditService::log($pdo, $userId, 'media.upload', 'media_library', $mediaId, null, ['path' => $relPath, 'category' => $category], 'Uploaded media asset');

        return ['id' => $mediaId, 'file_path' => $relPath, 'title_en' => $titleEn];
    }

    public static function delete(PDO $pdo, int $mediaId, int $userId): void
    {
        $stmt = $pdo->prepare('SELECT * FROM media_library WHERE id = ? LIMIT 1');
        $stmt->execute([$mediaId]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Media item not found.', 404);
        }
        if ((bool) $row['is_system']) {
            throw new RuntimeException('Core institutional system assets cannot be deleted.', 403);
        }

        $absPath = App::get()->baseDir() . '/public/' . ltrim((string) $row['file_path'], '/');
        if (is_file($absPath)) {
            @unlink($absPath);
        }

        $pdo->prepare('DELETE FROM media_library WHERE id = ?')->execute([$mediaId]);
        AuditService::log($pdo, $userId, 'media.delete', 'media_library', $mediaId, ['file_path' => $row['file_path']], null, 'Deleted unused media');
    }
}

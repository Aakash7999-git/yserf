<?php

declare(strict_types=1);

namespace Yserf\Services;

use PDO;

final class AuditService
{
    public static function log(
        PDO $pdo,
        ?int $userId,
        string $action,
        string $entityType,
        ?int $entityId = null,
        mixed $oldValue = null,
        mixed $newValue = null,
        ?string $reason = null
    ): void {
        try {
            $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), 0, 45);
            $stmt = $pdo->prepare(
                'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, old_value, new_value, reason, ip_address)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $action,
                $entityType,
                $entityId,
                $oldValue !== null ? json_encode($oldValue, JSON_UNESCAPED_UNICODE) : null,
                $newValue !== null ? json_encode($newValue, JSON_UNESCAPED_UNICODE) : null,
                $reason,
                $ip,
            ]);
        } catch (\Throwable) {
            // Non-blocking audit fallback
        }
    }

    public static function security(
        PDO $pdo,
        ?int $userId,
        string $eventType,
        ?string $portalKey,
        ?string $emailAttempted,
        string $status,
        ?string $details = null
    ): void {
        try {
            $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), 0, 45);
            $ua = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255);
            $stmt = $pdo->prepare(
                'INSERT INTO security_logs (user_id, event_type, portal_key, email_attempted, ip_address, user_agent, status, details)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $eventType,
                $portalKey,
                $emailAttempted,
                $ip,
                $ua,
                $status,
                $details,
            ]);
        } catch (\Throwable) {
            // Non-blocking audit fallback
        }
    }
}

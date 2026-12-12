<?php

declare(strict_types=1);

namespace Yserf\Services;

use PDO;
use RuntimeException;
use Yserf\Permissions;

final class CmsWorkflowService
{
    public const STATUSES = ['draft', 'pending_review', 'approved', 'published', 'rejected', 'archived'];

    public static function resolveTargetStatus(PDO $pdo, array $user, string $requestedStatus): string
    {
        $requestedStatus = strtolower(trim($requestedStatus));
        if (!in_array($requestedStatus, self::STATUSES, true)) {
            $requestedStatus = 'draft';
        }

        if (in_array($requestedStatus, ['approved', 'published'], true)) {
            if (!Permissions::can($pdo, (int) $user['role_id'], 'cms.approve')) {
                // Maker-checker fallback: authors without cms.approve submit to pending_review
                return 'pending_review';
            }
        }

        return $requestedStatus;
    }

    public static function recordRevision(PDO $pdo, string $entityType, int $entityId, array $snapshot, string $status, int $userId, string $note = ''): void
    {
        $verStmt = $pdo->prepare('SELECT COALESCE(MAX(version_no), 0) + 1 FROM content_revisions WHERE entity_type = ? AND entity_id = ?');
        $verStmt->execute([$entityType, $entityId]);
        $nextVer = (int) $verStmt->fetchColumn();

        $pdo->prepare(
            'INSERT INTO content_revisions (entity_type, entity_id, version_no, snapshot_json, workflow_status, changed_by, change_note)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $entityType,
            $entityId,
            $nextVer,
            json_encode($snapshot, JSON_UNESCAPED_UNICODE),
            $status,
            $userId,
            $note !== '' ? $note : null,
        ]);
    }

    public static function transitionPost(PDO $pdo, array $user, int $postId, string $newStatus): string
    {
        if (!in_array($newStatus, self::STATUSES, true)) {
            throw new RuntimeException('Invalid workflow status.', 422);
        }
        $resolved = self::resolveTargetStatus($pdo, $user, $newStatus);
        $uid = (int) $user['id'];

        $stmt = $pdo->prepare('SELECT * FROM cms_posts WHERE id = ? AND deleted_at IS NULL LIMIT 1');
        $stmt->execute([$postId]);
        $post = $stmt->fetch();
        if (!$post) {
            throw new RuntimeException('Content record not found.', 404);
        }

        $approvedBy = in_array($resolved, ['approved', 'published'], true) ? $uid : $post['approved_by'];
        $pdo->prepare('UPDATE cms_posts SET status = ?, approved_by = ?, submitted_by = COALESCE(submitted_by, ?) WHERE id = ?')
            ->execute([$resolved, $approvedBy, $uid, $postId]);

        self::recordRevision($pdo, 'cms_post', $postId, $post, $resolved, $uid, "Status changed to {$resolved}");
        AuditService::log($pdo, $uid, 'cms.post.' . $resolved, 'cms_post', $postId, ['status' => $post['status']], ['status' => $resolved]);

        return $resolved;
    }
}

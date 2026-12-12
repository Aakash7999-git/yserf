<?php

declare(strict_types=1);

namespace Yserf\Policies;

use PDO;
use Yserf\Permissions;

final class AccessPolicy
{
    public static function requirePermission(PDO $pdo, array $user, string $permission): void
    {
        if (!Permissions::can($pdo, (int) $user['role_id'], $permission)) {
            throw new \RuntimeException('Access denied: insufficient permissions for this action.', 403);
        }
    }

    public static function canAccessDepartment(array $user, ?int $departmentId): bool
    {
        if ($departmentId === null) {
            return true;
        }
        $globalRoles = ['super_admin', 'founder_trustee', 'board_trustee', 'office_staff', 'accounts', 'admission_coordinator'];
        if (in_array($user['role_slug'] ?? '', $globalRoles, true)) {
            return true;
        }
        if (($user['role_slug'] ?? '') === 'department_head' && !empty($user['department_id'])) {
            return (int) $user['department_id'] === $departmentId;
        }
        return empty($user['department_id']) || (int) $user['department_id'] === $departmentId;
    }

    public static function canAccessOwnRecord(array $user, ?int $ownerUserId): bool
    {
        $privileged = ['super_admin', 'founder_trustee', 'board_trustee', 'department_head', 'institution_head', 'office_staff', 'accounts', 'admission_coordinator'];
        if (in_array($user['role_slug'] ?? '', $privileged, true)) {
            return true;
        }
        return $ownerUserId !== null && (int) $user['id'] === $ownerUserId;
    }
}

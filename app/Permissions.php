<?php

declare(strict_types=1);

namespace Yserf;

use PDO;

final class Permissions
{
    public static function can(PDO $pdo, int $roleId, string $permissionCode): bool
    {
        $roleSlugStmt = $pdo->prepare('SELECT slug FROM roles WHERE id = ? AND active = 1 LIMIT 1');
        $roleSlugStmt->execute([$roleId]);
        $slug = (string) $roleSlugStmt->fetchColumn();
        if ($slug === 'super_admin') {
            return true;
        }

        $stmt = $pdo->prepare(
            'SELECT 1
             FROM role_permissions rp
             INNER JOIN permissions p ON p.id = rp.permission_id
             WHERE rp.role_id = ? AND p.code = ?
             LIMIT 1'
        );
        $stmt->execute([$roleId, $permissionCode]);
        return (bool) $stmt->fetchColumn();
    }

    public static function allForRole(PDO $pdo, int $roleId): array
    {
        $roleSlugStmt = $pdo->prepare('SELECT slug FROM roles WHERE id = ? AND active = 1 LIMIT 1');
        $roleSlugStmt->execute([$roleId]);
        $slug = (string) $roleSlugStmt->fetchColumn();

        if ($slug === 'super_admin') {
            return $pdo->query('SELECT code FROM permissions')->fetchAll(PDO::FETCH_COLUMN) ?: [];
        }

        $stmt = $pdo->prepare(
            'SELECT p.code
             FROM role_permissions rp
             INNER JOIN permissions p ON p.id = rp.permission_id
             WHERE rp.role_id = ?'
        );
        $stmt->execute([$roleId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }

    public static function canAny(PDO $pdo, int $roleId, array $codes): bool
    {
        if (empty($codes)) {
            return true;
        }
        $granted = self::allForRole($pdo, $roleId);
        foreach ($codes as $code) {
            if (in_array($code, $granted, true)) {
                return true;
            }
        }
        return false;
    }
}

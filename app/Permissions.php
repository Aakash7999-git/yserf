<?php

declare(strict_types=1);

namespace Yserf;

final class Permissions
{
    public static function can(\PDO $pdo, int $roleId, string $permissionCode): bool
    {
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
}

<?php

declare(strict_types=1);

namespace Yserf\Middleware;

use PDO;
use Yserf\Core\Response;
use Yserf\Permissions;

final class PermissionMiddleware
{
    public static function require(PDO $pdo, array $user, string $permission): void
    {
        if (!Permissions::can($pdo, (int) $user['role_id'], $permission)) {
            Response::json(403, [
                'success' => false,
                'message' => 'Access denied. You do not hold permission: ' . $permission,
            ]);
        }
    }
}

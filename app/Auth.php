<?php

declare(strict_types=1);

namespace Yserf;

use RuntimeException;

final class Auth
{
    public static function login(\PDO $pdo, string $email, string $password): array
    {
        Security::startSession();

        $stmt = $pdo->prepare(
            'SELECT id, role_id, name, email, password_hash, active, failed_login_attempts, locked_until
             FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch();

        if (!$user) {
            throw new RuntimeException('Invalid email or password.', 401);
        }

        if (!(bool) $user['active']) {
            throw new RuntimeException('This account is inactive.', 403);
        }

        if (!empty($user['locked_until']) && strtotime((string) $user['locked_until']) > time()) {
            throw new RuntimeException('This account is temporarily locked.', 423);
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            $attempts = (int) ($user['failed_login_attempts'] ?? 0) + 1;
            $lockedUntil = $attempts >= 5 ? date('Y-m-d H:i:s', time() + 900) : null;
            $pdo->prepare(
                'UPDATE users SET failed_login_attempts = ?, locked_until = ? WHERE id = ?'
            )->execute([$attempts, $lockedUntil, (int) $user['id']]);

            throw new RuntimeException('Invalid email or password.', 401);
        }

        $pdo->prepare(
            'UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login_at = NOW() WHERE id = ?'
        )->execute([(int) $user['id']]);

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'role_id' => (int) $user['role_id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
        ];

        return $_SESSION['user'];
    }

    public static function logout(): void
    {
        Security::startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public static function user(): ?array
    {
        Security::startSession();
        return is_array($_SESSION['user'] ?? null) ? $_SESSION['user'] : null;
    }
}

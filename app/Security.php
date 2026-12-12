<?php

declare(strict_types=1);

namespace Yserf;

final class Security
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name(getenv('SESSION_NAME') ?: 'yserf_session');
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        ]);
        session_start();
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        self::startSession();
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function cleanText(string $value, int $maxLength = 255): string
    {
        $value = trim($value);
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
        return mb_substr($value, 0, $maxLength);
    }

    public static function cleanMultiline(string $value, int $maxLength = 5000): string
    {
        $value = trim($value);
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
        return mb_substr($value, 0, $maxLength);
    }

    public static function checkRateLimit(string $bucket, int $maxRequests = 12, int $windowSeconds = 300): bool
    {
        self::startSession();
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        $key = 'rl_' . preg_replace('/[^a-z0-9_]/i', '_', $bucket) . '_' . md5($ip);
        $now = time();

        $hits = $_SESSION['_rate_limits'][$key] ?? [];
        $hits = array_values(array_filter($hits, static fn (int $ts): bool => ($now - $ts) < $windowSeconds));

        if (count($hits) >= $maxRequests) {
            $_SESSION['_rate_limits'][$key] = $hits;
            return false;
        }

        $hits[] = $now;
        $_SESSION['_rate_limits'][$key] = $hits;
        return true;
    }

    public static function csvSafe(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'" . $str;
        }
        return $str;
    }
}

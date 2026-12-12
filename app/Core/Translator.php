<?php

declare(strict_types=1);

namespace Yserf\Core;

final class Translator
{
    private static string $lang = 'en';
    private static array $messages = [];

    public static function init(): void
    {
        $requested = $_GET['lang'] ?? null;
        if ($requested === 'en' || $requested === 'hi') {
            $_SESSION['yserf_lang'] = $requested;
            setcookie('yserf_lang', $requested, [
                'expires' => time() + 86400 * 30,
                'path' => '/',
                'httponly' => false,
                'samesite' => 'Lax',
            ]);
        }

        $sessionLang = $_SESSION['yserf_lang'] ?? ($_COOKIE['yserf_lang'] ?? 'en');
        self::$lang = ($sessionLang === 'hi') ? 'hi' : 'en';

        $baseDir = dirname(__DIR__, 2);
        $file = $baseDir . '/resources/lang/' . self::$lang . '.php';
        if (is_file($file)) {
            self::$messages = require $file;
        }
    }

    public static function lang(): string
    {
        return self::$lang;
    }

    public static function isHindi(): bool
    {
        return self::$lang === 'hi';
    }

    public static function get(string $key, ?string $fallback = null): string
    {
        return (string) (self::$messages[$key] ?? ($fallback ?? $key));
    }

    public static function bi(string $en, ?string $hi = null): string
    {
        if (self::$lang === 'hi' && $hi !== null && trim($hi) !== '') {
            return $hi;
        }
        return $en;
    }
}

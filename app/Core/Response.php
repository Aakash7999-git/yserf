<?php

declare(strict_types=1);

namespace Yserf\Core;

final class Response
{
    public static function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }

    public static function json(int $status, array $payload): never
    {
        self::sendSecurityHeaders();
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function redirect(string $url, int $status = 302): never
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    public static function html(string $content, int $status = 200): never
    {
        self::sendSecurityHeaders();
        header('Content-Type: text/html; charset=utf-8');
        http_response_code($status);
        echo $content;
        exit;
    }
}

<?php

declare(strict_types=1);

namespace Yserf\Core;

use PDO;
use Yserf\Database;
use Yserf\Environment;
use Yserf\Security;

final class App
{
    private static ?self $instance = null;
    private string $baseDir;
    private array $config;

    private function __construct(string $baseDir)
    {
        $this->baseDir = rtrim($baseDir, '/\\');
        $composerAutoload = $this->baseDir . '/vendor/autoload.php';
        if (is_file($composerAutoload)) {
            require_once $composerAutoload;
        }
        Environment::load($this->baseDir . '/.env');
        $this->config = require $this->baseDir . '/config/app.php';
        Security::startSession();
        Translator::init();
    }

    public static function boot(string $baseDir): self
    {
        if (self::$instance === null) {
            self::$instance = new self($baseDir);
        }
        return self::$instance;
    }

    public static function get(): self
    {
        if (self::$instance === null) {
            return self::boot(dirname(__DIR__, 2));
        }
        return self::$instance;
    }

    public function baseDir(): string
    {
        return $this->baseDir;
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }

    public function pdo(): PDO
    {
        return Database::connection();
    }

    public function basePath(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));
        if ($dir === '/' || $dir === '.' || $dir === '\\') {
            return '';
        }
        return rtrim($dir, '/');
    }

    public function url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        $base = $this->basePath();
        return $path === '' ? ($base === '' ? '/' : $base . '/') : ($base . '/' . $path);
    }

    public function asset(string $path): string
    {
        $rel = 'assets/' . ltrim($path, '/');
        $url = $this->url($rel);
        if (str_ends_with($rel, '.css') || str_ends_with($rel, '.js')) {
            $fsPath = $this->baseDir . '/public/' . $rel;
            if (is_file($fsPath)) {
                $url .= '?v=' . filemtime($fsPath);
            }
        }
        return $url;
    }
}

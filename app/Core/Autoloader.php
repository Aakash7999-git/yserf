<?php

declare(strict_types=1);

namespace Yserf\Core;

final class Autoloader
{
    public static function register(string $baseDir): void
    {
        $vendorAutoload = $baseDir . '/vendor/autoload.php';
        if (is_file($vendorAutoload)) {
            require_once $vendorAutoload;
        }

        spl_autoload_register(static function (string $class) use ($baseDir): void {
            $prefix = 'Yserf\\';
            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = $baseDir . '/app/' . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}

<?php

declare(strict_types=1);

namespace Yserf\Core;

final class View
{
    public static function render(string $template, array $data = [], ?string $layout = null): string
    {
        $app = App::get();
        $viewPath = $app->baseDir() . '/resources/views/' . ltrim($template, '/') . '.php';
        if (!is_file($viewPath)) {
            throw new \RuntimeException("View template not found: {$template}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewPath;
        $content = (string) ob_get_clean();

        if ($layout === null) {
            return $content;
        }

        $layoutPath = $app->baseDir() . '/resources/views/layouts/' . ltrim($layout, '/') . '.php';
        if (!is_file($layoutPath)) {
            throw new \RuntimeException("Layout template not found: {$layout}");
        }

        ob_start();
        require $layoutPath;
        return (string) ob_get_clean();
    }

    public static function partial(string $partial, array $data = []): void
    {
        $app = App::get();
        $path = $app->baseDir() . '/resources/views/' . ltrim($partial, '/') . '.php';
        if (!is_file($path)) {
            return;
        }
        extract($data, EXTR_SKIP);
        require $path;
    }

    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

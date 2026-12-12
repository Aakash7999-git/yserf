<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Middleware\AuthMiddleware;

$app = App::boot(dirname(__DIR__));
$request = new Request();
$user = AuthMiddleware::requireUser($request, true);
$isHi = Translator::isHindi();

$html = View::render('auth/change-password', [
    'pageTitle' => $isHi ? 'नया पासवर्ड सेट करें — YSERF' : 'Change Temporary Password — YSERF Enterprise Portal',
    'user' => $user,
], 'auth');

Response::html($html);

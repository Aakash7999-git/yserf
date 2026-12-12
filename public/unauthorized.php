<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Auth;
use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::boot(dirname(__DIR__));
$request = new Request();
$isHi = Translator::isHindi();
$user = Auth::user();
$reason = Security::cleanText((string) $request->query('reason', ''), 120);

$html = View::render('auth/unauthorized', [
    'pageTitle' => ($isHi ? 'अनधिकृत प्रवेश — YSERF' : '403 Unauthorized Access — YSERF Portal'),
    'user' => $user,
    'reason' => $reason,
], 'auth');

Response::html($html, 403);

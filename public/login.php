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

$existing = Auth::user();
if ($existing !== null) {
    Response::redirect($app->url(!empty($existing['needs_role_selection']) ? 'workspace.php' : 'portal.php'));
}

$isHi = Translator::isHindi();
$state = Security::cleanText((string) $request->query('state', ''), 30);

$html = View::render('auth/login', [
    'pageTitle' => ($isHi ? 'YSERF पोर्टल लॉगिन' : 'Sign In — YSERF Enterprise Portal'),
    'state' => $state,
], 'auth');

Response::html($html);

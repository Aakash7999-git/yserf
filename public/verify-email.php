<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Services\AuthWorkflowService;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();
$request = new Request();
$isHi = Translator::isHindi();

$token = trim((string) $request->query('token', ''));
$result = null;
$errorMsg = null;

if ($token !== '') {
    try {
        $result = AuthWorkflowService::verifyEmailToken($pdo, $token);
    } catch (\RuntimeException $e) {
        $errorMsg = $e->getMessage();
    }
}

$html = View::render('auth/verify-email', [
    'pageTitle' => ($isHi ? 'ईमेल सत्यापन — YSERF' : 'Email Verification — YSERF Portal'),
    'hasToken' => $token !== '',
    'result' => $result,
    'errorMsg' => $errorMsg,
], 'auth');

Response::html($html);

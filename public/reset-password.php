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
$tokenRecord = $token !== '' ? AuthWorkflowService::validateResetToken($pdo, $token) : null;

$html = View::render('auth/reset-password', [
    'pageTitle' => ($isHi ? 'नया पासवर्ड सेट करें — YSERF' : 'Reset Password — YSERF Portal'),
    'token' => $token,
    'tokenValid' => $tokenRecord !== null,
    'accountEmail' => $tokenRecord['email'] ?? '',
], 'auth');

Response::html($html);

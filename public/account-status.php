<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Security;

$app = App::boot(dirname(__DIR__));
$request = new Request();
$isHi = Translator::isHindi();

$allowedStates = [
    'pending_verification',
    'pending_approval',
    'suspended',
    'rejected',
    'locked',
    'logged_out',
    'expired',
];

$state = strtolower(Security::cleanText((string) $request->query('state', ''), 32));
$notice = $_SESSION['auth_status_notice'] ?? [];
if ($state === '' && !empty($notice['state'])) {
    $state = (string) $notice['state'];
}
if (!in_array($state, $allowedStates, true)) {
    $state = 'pending_approval';
}

$html = View::render('auth/account-status', [
    'pageTitle' => ($isHi ? 'खाता स्थिति — YSERF' : 'Account Status — YSERF Portal'),
    'state' => $state,
    'notice' => $notice,
], 'auth');

Response::html($html);

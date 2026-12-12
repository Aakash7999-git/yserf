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
$selectedPortal = Security::cleanText((string) $request->query('portal', 'general'), 40);
$state = Security::cleanText((string) $request->query('state', ''), 30);

$portals = [
    'general' => ['en' => 'Unified Institutional Login', 'hi' => 'एकीकृत संस्थागत लॉगिन', 'icon' => 'bi-shield-lock-fill'],
    'super_admin' => ['en' => 'Administration Portal', 'hi' => 'प्रशासन पोर्टल', 'icon' => 'bi-cpu'],
    'trustee' => ['en' => 'Trustee / Leadership Portal', 'hi' => 'न्यास / नेतृत्व पोर्टल', 'icon' => 'bi-bank2'],
    'department' => ['en' => 'Department / Institution Portal', 'hi' => 'विभाग / संस्थान पोर्टल', 'icon' => 'bi-diagram-3'],
    'faculty' => ['en' => 'Faculty Portal', 'hi' => 'संकाय पोर्टल', 'icon' => 'bi-person-workspace'],
    'staff' => ['en' => 'Staff Portal', 'hi' => 'कार्यालय स्टाफ पोर्टल', 'icon' => 'bi-briefcase'],
    'accounts' => ['en' => 'Accounts Portal', 'hi' => 'लेखा / वित्त पोर्टल', 'icon' => 'bi-currency-rupee'],
    'admission' => ['en' => 'Admission Portal', 'hi' => 'प्रवेश समन्वयक पोर्टल', 'icon' => 'bi-door-open'],
    'student' => ['en' => 'Student Portal', 'hi' => 'विद्यार्थी पोर्टल', 'icon' => 'bi-mortarboard'],
    'volunteer' => ['en' => 'Volunteer / NGO Portal', 'hi' => 'स्वयंसेवक / एनजीओ पोर्टल', 'icon' => 'bi-person-hearts'],
    'researcher' => ['en' => 'Researcher Portal', 'hi' => 'शोधकर्ता पोर्टल', 'icon' => 'bi-journal-richtext'],
    'donor' => ['en' => 'Donor Portal', 'hi' => 'दाता पोर्टल', 'icon' => 'bi-gift'],
    'public_user' => ['en' => 'Member Portal', 'hi' => 'सदस्य पोर्टल', 'icon' => 'bi-person'],
];

if (!isset($portals[$selectedPortal])) {
    $selectedPortal = 'general';
}

$html = View::render('auth/login', [
    'pageTitle' => ($isHi ? 'YSERF पोर्टल लॉगिन' : 'Sign In — YSERF Institutional Portal'),
    'portals' => $portals,
    'selectedPortal' => $selectedPortal,
    'state' => $state,
], 'auth');

Response::html($html);

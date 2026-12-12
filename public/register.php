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
use Yserf\Services\AuthWorkflowService;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();
$request = new Request();

$existing = Auth::user();
if ($existing !== null) {
    Response::redirect($app->url(!empty($existing['needs_role_selection']) ? 'workspace.php' : 'portal.php'));
}

$isHi = Translator::isHindi();
$selectedRole = strtolower(Security::cleanText((string) $request->query('role', 'student'), 40));
if (!isset(AuthWorkflowService::REGISTRATION_ROLES[$selectedRole])) {
    $selectedRole = 'student';
}

$departments = $pdo->query('SELECT id, name_en, name_hi FROM departments ORDER BY name_en ASC')->fetchAll();
$institutions = $pdo->query('SELECT id, name_en, name_hi FROM institutions ORDER BY name_en ASC')->fetchAll();
$courses = $pdo->query('SELECT id, title_en, title_hi, category_en FROM courses WHERE status = "published" ORDER BY title_en ASC')->fetchAll();

$html = View::render('auth/register', [
    'pageTitle' => ($isHi ? 'YSERF पंजीकरण' : 'Create Account — YSERF Portal'),
    'cardMaxWidth' => '680px',
    'brandHeadline' => $isHi ? 'YSERF संस्थागत सदस्यता एवं पंजीकरण' : 'Join the YSERF Institutional Community',
    'brandCopy' => $isHi
        ? 'विद्यार्थी, संकाय, शोधकर्ता, स्वयंसेवक, दाता या सामुदायिक सदस्य के रूप में अपना व्यक्तिगत खाता बनाएँ।'
        : 'Register your individual account as a Student, Faculty member, Researcher, Volunteer, Donor, or Community Member.',
    'roles' => AuthWorkflowService::REGISTRATION_ROLES,
    'selectedRole' => $selectedRole,
    'departments' => $departments,
    'institutions' => $institutions,
    'courses' => $courses,
], 'auth');

Response::html($html);

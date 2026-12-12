<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Auth;
use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\View;
use Yserf\Security;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();
$request = new Request();

$user = Auth::user();
if ($user === null) {
    Response::redirect($app->url('login.php'));
}

if ($request->method() === 'POST') {
    if (!Security::verifyCsrfToken((string) $request->input('csrfToken', ''))) {
        Response::html('Security token expired. <a href="workspace.php">Retry</a>', 419);
    }

    $roleId = (int) $request->input('role_id', 0);
    $deptId = $request->input('department_id') !== null ? (int) $request->input('department_id') : null;
    $instId = $request->input('institution_id') !== null ? (int) $request->input('institution_id') : null;

    Auth::switchWorkspace($pdo, $roleId, $deptId, $instId);
    Response::redirect($app->url('portal.php'));
}

$roles = Auth::fetchUserRoles($pdo, (int) $user['id'], (int) $user['role_id']);
$html = View::render('auth/workspace', [
    'user' => $user,
    'roles' => $roles,
    'csrfToken' => Security::csrfToken(),
]);
Response::html($html);

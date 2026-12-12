<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Middleware\AuthMiddleware;
use Yserf\Permissions;
use Yserf\Policies\AccessPolicy;
use Yserf\Security;
use Yserf\Services\AuditService;
use Yserf\Services\DocumentStudioService;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();
$request = new Request();
$user = AuthMiddleware::requireUser($request);

$serial = strtoupper(Security::cleanText((string) $request->query('serial', ''), 80));
if ($serial === '') {
    Response::html('Document serial is required.', 400);
}

$stmt = $pdo->prepare('SELECT * FROM documents WHERE serial_number = ? LIMIT 1');
$stmt->execute([$serial]);
$doc = $stmt->fetch();
if (!$doc) {
    Response::html('Document not found.', 404);
}

$canGlobal = Permissions::can($pdo, (int) $user['role_id'], 'document.view') && AccessPolicy::isGlobalRole($user);
$canStudent = !empty($doc['student_id']) && AccessPolicy::canAccessStudentRecord($pdo, $user, (int) $doc['student_id']);
$canOwn = AccessPolicy::canAccessOwnRecord($user, $doc['user_id'] !== null ? (int) $doc['user_id'] : null, null)
    || strcasecmp((string) $doc['holder_name'], (string) ($user['name'] ?? '')) === 0;

if (!$canGlobal && !$canStudent && !$canOwn) {
    Response::html('Access denied for this document.', 403);
}

$absPath = '';
if (!empty($doc['pdf_path']) && is_file($app->baseDir() . '/' . $doc['pdf_path'])) {
    $absPath = $app->baseDir() . '/' . $doc['pdf_path'];
} else {
    $absPath = DocumentStudioService::generatePdfForDocument($pdo, (int) $doc['id']);
}

AuditService::log($pdo, (int) $user['id'], 'document.download', 'document', (int) $doc['id'], null, ['serial' => $serial]);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($absPath) . '"');
header('Content-Length: ' . filesize($absPath));
header('X-Content-Type-Options: nosniff');
readfile($absPath);
exit;

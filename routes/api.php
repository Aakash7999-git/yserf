<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Security.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Permissions.php';

use Yserf\Security;
use Yserf\Auth;
use Yserf\Permissions;

function jsonResponse(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function validateRequired(array $input, array $fields): ?string
{
    foreach ($fields as $field) {
        if (!isset($input[$field]) || trim((string) $input[$field]) === '') {
            return $field;
        }
    }
    return null;
}

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'csrf') {
    jsonResponse(200, ['success' => true, 'csrfToken' => Security::csrfToken()]);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'me') {
    $user = Auth::user();
    jsonResponse(200, [
        'success' => true,
        'authenticated' => $user !== null,
        'user' => $user,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'verify') {
    $serial = strtoupper(Security::cleanText((string) ($_GET['serial'] ?? ''), 80));
    if ($serial === '') {
        jsonResponse(422, ['success' => false, 'message' => 'Document serial is required.']);
    }

    $stmt = $pdo->prepare(
        'SELECT document_type, serial_number, holder_name, status, approved_information, issued_at
         FROM documents WHERE serial_number = ? AND status = ?'
    );
    $stmt->execute([$serial, 'issued']);
    $document = $stmt->fetch();

    if (!$document) {
        jsonResponse(404, ['success' => false, 'message' => 'No active issued document was found.']);
    }

    jsonResponse(200, [
        'success' => true,
        'document' => [
            'documentType' => $document['document_type'],
            'serialNumber' => $document['serial_number'],
            'holderName' => $document['holder_name'],
            'issuedAt' => $document['issued_at'],
        ],
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, ['success' => false, 'message' => 'Method not allowed.']);
}

$input = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

if (!Security::verifyCsrfToken((string) ($input['csrfToken'] ?? ''))) {
    jsonResponse(419, ['success' => false, 'message' => 'Security session expired. Refresh and try again.']);
}

if ($action === 'login') {
    $missing = validateRequired($input, ['email', 'password']);
    if ($missing) {
        jsonResponse(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }

    if (!filter_var((string) $input['email'], FILTER_VALIDATE_EMAIL)) {
        jsonResponse(422, ['success' => false, 'message' => 'A valid email address is required.']);
    }

    try {
        $user = Auth::login(
            $pdo,
            (string) $input['email'],
            (string) $input['password']
        );
        jsonResponse(200, [
            'success' => true,
            'message' => 'Login successful.',
            'user' => $user,
        ]);
    } catch (\RuntimeException $exception) {
        $status = (int) $exception->getCode();
        jsonResponse($status >= 400 && $status <= 599 ? $status : 401, [
            'success' => false,
            'message' => $exception->getMessage(),
        ]);
    }
}

if ($action === 'logout') {
    Auth::logout();
    jsonResponse(200, ['success' => true, 'message' => 'Logged out.']);
}

if ($action === 'admission') {
    $missing = validateRequired($input, ['courseId', 'applicantName', 'email', 'phone']);
    if ($missing) {
        jsonResponse(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }

    if (!filter_var((string) $input['email'], FILTER_VALIDATE_EMAIL)) {
        jsonResponse(422, ['success' => false, 'message' => 'A valid email address is required.']);
    }

    $reference = 'YSERF-ADM-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
    $stmt = $pdo->prepare(
        'INSERT INTO admission_applications
         (reference, course_id, applicant_name, guardian_name, date_of_birth, email, phone, consent_verified)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $reference,
        (int) $input['courseId'],
        Security::cleanText((string) $input['applicantName'], 150),
        isset($input['guardianName']) ? Security::cleanText((string) $input['guardianName'], 150) : null,
        isset($input['dateOfBirth']) ? Security::cleanText((string) $input['dateOfBirth'], 10) : null,
        strtolower(Security::cleanText((string) $input['email'], 190)),
        Security::cleanText((string) $input['phone'], 20),
        !empty($input['consentVerified']) ? 1 : 0,
    ]);

    jsonResponse(201, [
        'success' => true,
        'reference' => $reference,
        'message' => 'Application submitted. Your application is under review.',
    ]);
}

if ($action === 'volunteer') {
    $missing = validateRequired($input, ['fullName', 'email', 'phone', 'consentVerified']);
    if ($missing) {
        jsonResponse(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    if (!filter_var((string) $input['email'], FILTER_VALIDATE_EMAIL)) {
        jsonResponse(422, ['success' => false, 'message' => 'A valid email address is required.']);
    }

    $reference = 'YSERF-VOL-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
    $stmt = $pdo->prepare(
        'INSERT INTO volunteer_applications
         (application_ref, full_name, email, phone, skills, availability, consent_verified)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $reference,
        Security::cleanText((string) $input['fullName'], 150),
        strtolower(Security::cleanText((string) $input['email'], 190)),
        Security::cleanText((string) $input['phone'], 20),
        isset($input['skills']) ? Security::cleanText((string) $input['skills'], 2000) : null,
        isset($input['availability']) ? Security::cleanText((string) $input['availability'], 2000) : null,
        (int) ((bool) $input['consentVerified']),
    ]);

    jsonResponse(201, [
        'success' => true,
        'reference' => $reference,
        'message' => 'Volunteer application submitted.',
    ]);
}

if ($action === 'enquiry') {
    $missing = validateRequired($input, ['name', 'email', 'subject', 'message']);
    if ($missing) {
        jsonResponse(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    if (!filter_var((string) $input['email'], FILTER_VALIDATE_EMAIL)) {
        jsonResponse(422, ['success' => false, 'message' => 'A valid email address is required.']);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO contact_enquiries (name, email, phone, subject, message)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        Security::cleanText((string) $input['name'], 150),
        strtolower(Security::cleanText((string) $input['email'], 190)),
        isset($input['phone']) ? Security::cleanText((string) $input['phone'], 20) : null,
        Security::cleanText((string) $input['subject'], 190),
        Security::cleanText((string) $input['message'], 5000),
    ]);

    jsonResponse(201, ['success' => true, 'message' => 'Your enquiry has been submitted.']);
}

jsonResponse(404, ['success' => false, 'message' => 'Unknown API action.']);

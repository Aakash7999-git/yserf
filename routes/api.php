<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Auth;
use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\SerialAllocator;
use Yserf\Integrations\RazorpayClient;
use Yserf\Middleware\AuthMiddleware;
use Yserf\Middleware\CsrfMiddleware;
use Yserf\Middleware\PermissionMiddleware;
use Yserf\Security;
use Yserf\Services\AuditService;
use Yserf\Services\AuthStatusException;
use Yserf\Services\AuthWorkflowService;
use Yserf\Services\DocumentStudioService;
use Yserf\Services\PricingService;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();
$request = new Request();
$action = (string) $request->query('action', '');

function validateRequiredFields(array $input, array $fields): ?string
{
    foreach ($fields as $field) {
        if (!isset($input[$field]) || trim((string) $input[$field]) === '') {
            return $field;
        }
    }
    return null;
}

// --- GET Endpoints ---
if ($request->method() === 'GET') {
    if ($action === 'csrf') {
        Response::json(200, ['success' => true, 'csrfToken' => Security::csrfToken()]);
    }

    if ($action === 'me') {
        $user = Auth::user();
        Response::json(200, [
            'success' => true,
            'authenticated' => $user !== null,
            'user' => $user,
            'roles' => Auth::availableRoles(),
        ]);
    }

    if ($action === 'pricing_quote') {
        try {
            $quote = PricingService::calculateQuote($pdo, [
                'courseId' => (int) $request->query('courseId', 0),
                'programId' => (int) $request->query('programId', 0),
                'option' => (string) $request->query('option', 'course_only'),
                'promoCode' => (string) $request->query('promoCode', ''),
            ]);
            Response::json(200, ['success' => true, 'quote' => $quote]);
        } catch (\RuntimeException $e) {
            $code = (int) $e->getCode();
            Response::json($code >= 400 && $code <= 599 ? $code : 422, ['success' => false, 'message' => $e->getMessage()]);
        }
    }

    if ($action === 'verify') {
        $serial = strtoupper(Security::cleanText((string) $request->query('serial', ''), 80));
        if ($serial === '') {
            Response::json(422, ['success' => false, 'message' => 'Document serial is required.']);
        }

        $stmt = $pdo->prepare(
            'SELECT document_type, serial_number, holder_name, status, approved_information, issued_at, revoked_at, revoked_reason
             FROM documents WHERE serial_number = ? LIMIT 1'
        );
        $stmt->execute([$serial]);
        $document = $stmt->fetch();

        if (!$document) {
            DocumentStudioService::logVerification($pdo, $serial, 'not_found');
            Response::json(404, ['success' => false, 'message' => 'No matching issued document was found.']);
        }

        $logStatus = ($document['status'] === 'issued') ? 'valid' : (($document['status'] === 'revoked') ? 'revoked' : 'cancelled');
        DocumentStudioService::logVerification($pdo, $serial, $logStatus);

        Response::json(200, [
            'success' => true,
            'document' => [
                'documentType' => $document['document_type'],
                'serialNumber' => $document['serial_number'],
                'holderName' => $document['holder_name'],
                'status' => $document['status'],
                'issuedAt' => $document['issued_at'],
                'revokedAt' => $document['revoked_at'],
                'revokedReason' => $document['revoked_reason'],
            ],
        ]);
    }

    Response::json(405, ['success' => false, 'message' => 'Method or action not allowed.']);
}

if ($request->method() !== 'POST') {
    Response::json(405, ['success' => false, 'message' => 'Method not allowed.']);
}

// --- Server-to-Server Razorpay Webhook (HMAC Signature Verified, No Browser CSRF) ---
if ($action === 'razorpay_webhook') {
    $rawBody = (string) file_get_contents('php://input');
    $sigHeader = (string) ($_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '');
    if (!RazorpayClient::verifyWebhookSignature($rawBody, $sigHeader)) {
        Response::json(401, ['success' => false, 'message' => 'Invalid webhook signature.']);
    }
    $payload = json_decode($rawBody, true);
    if (!is_array($payload)) {
        Response::json(400, ['success' => false, 'message' => 'Invalid JSON payload.']);
    }
    $eventId = Security::cleanText((string) ($payload['event_id'] ?? ($_SERVER['HTTP_X_RAZORPAY_EVENT_ID'] ?? hash('sha256', $rawBody))), 100);
    $eventType = Security::cleanText((string) ($payload['event'] ?? 'unknown'), 80);

    $pdo->beginTransaction();
    try {
        $chk = $pdo->prepare('SELECT id, processed FROM payment_webhooks WHERE webhook_event_id = ? LIMIT 1');
        $chk->execute([$eventId]);
        $existing = $chk->fetch();
        if ($existing) {
            $pdo->commit();
            Response::json(200, ['success' => true, 'idempotent' => true, 'message' => 'Webhook already processed.']);
        }

        $pdo->prepare('INSERT INTO payment_webhooks (webhook_event_id, event_type, signature_valid, processed, payload, processed_at) VALUES (?, ?, 1, 1, ?, NOW())')
            ->execute([$eventId, $eventType, $rawBody]);

        if ($eventType === 'payment.captured') {
            $entity = $payload['payload']['payment']['entity'] ?? [];
            $rzpOrderId = Security::cleanText((string) ($entity['order_id'] ?? ''), 80);
            $rzpPayId = Security::cleanText((string) ($entity['id'] ?? ''), 80);
            if ($rzpOrderId !== '' && $rzpPayId !== '') {
                $ordStmt = $pdo->prepare('SELECT id, amount_paise FROM payment_orders WHERE razorpay_order_id = ? LIMIT 1');
                $ordStmt->execute([$rzpOrderId]);
                $ord = $ordStmt->fetch();
                if ($ord) {
                    $pdo->prepare('INSERT IGNORE INTO payment_transactions (order_id, razorpay_payment_id, signature_verified, amount_paise, method, status, raw_payload, captured_at) VALUES (?, ?, 1, ?, ?, "captured", ?, NOW())')
                        ->execute([(int) $ord['id'], $rzpPayId, (int) $ord['amount_paise'], Security::cleanText((string) ($entity['method'] ?? 'online'), 40), $rawBody]);
                    $pdo->prepare('UPDATE payment_orders SET status = "captured" WHERE id = ?')->execute([(int) $ord['id']]);
                    $pdo->prepare('UPDATE admission_applications SET payment_status = "paid" WHERE payment_order_id = ?')->execute([(int) $ord['id']]);
                }
            }
        }

        $pdo->commit();
        Response::json(200, ['success' => true, 'message' => 'Webhook processed.']);
    } catch (\Throwable) {
        $pdo->rollBack();
        Response::json(500, ['success' => false, 'message' => 'Webhook processing error.']);
    }
}

CsrfMiddleware::verify($request);
if (in_array($action, ['login', 'register', 'admission', 'volunteer', 'enquiry', 'donate', 'event_register', 'award_nominate'], true)) {
    if (!Security::checkRateLimit('api_' . $action, 15, 300)) {
        Response::json(429, ['success' => false, 'message' => 'Too many requests. Please wait a few minutes before trying again.']);
    }
}
$input = $request->all();

// --- Authentication Endpoints ---
if ($action === 'login') {
    $missing = validateRequiredFields($input, ['email', 'password']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }

    try {
        $user = AuthWorkflowService::authenticate(
            $pdo,
            (string) $input['email'],
            (string) $input['password'],
            Security::cleanText((string) ($input['portalKey'] ?? 'general'), 40),
            !empty($input['remember'])
        );
        setcookie('yserf_session_hint', '1', [
            'expires' => !empty($input['remember']) ? time() + 604800 : 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $redirectTarget = !empty($user['must_change_password'])
            ? $app->url('change-password.php')
            : (!empty($user['needs_role_selection']) ? $app->url('workspace.php') : $app->url('portal.php'));

        Response::json(200, [
            'success' => true,
            'message' => 'Login successful.',
            'mustChangePassword' => !empty($user['must_change_password']),
            'needsRoleSelection' => !empty($user['needs_role_selection']),
            'redirectTo' => $redirectTarget,
            'user' => $user,
        ]);
    } catch (AuthStatusException $exception) {
        $status = (int) $exception->getCode();
        Response::json($status >= 400 && $status <= 599 ? $status : 403, [
            'success' => false,
            'accountState' => $exception->accountState(),
            'redirectTo' => $app->url('account-status.php?state=' . urlencode($exception->accountState())),
            'message' => $exception->getMessage(),
        ]);
    } catch (\RuntimeException $exception) {
        $status = (int) $exception->getCode();
        Response::json($status >= 400 && $status <= 599 ? $status : 401, [
            'success' => false,
            'message' => $exception->getMessage(),
        ]);
    }
}

if ($action === 'register') {
    try {
        $result = AuthWorkflowService::register($pdo, $input);
        $_SESSION['auth_status_notice'] = [
            'state' => 'pending_verification',
            'name' => Security::cleanText((string) ($input['name'] ?? ''), 150),
            'email' => $result['email'],
            'reason' => "Application Reference: {$result['application_ref']}. Please check your email for your verification link.",
        ];
        Response::json(201, [
            'success' => true,
            'message' => 'Registration received! Please verify your email address using the verification link sent to your inbox.',
            'applicationRef' => $result['application_ref'],
            'redirectTo' => $app->url('account-status.php?state=pending_verification'),
        ]);
    } catch (\RuntimeException $exception) {
        $status = (int) $exception->getCode();
        Response::json($status >= 400 && $status <= 599 ? $status : 422, [
            'success' => false,
            'message' => $exception->getMessage(),
        ]);
    }
}

if ($action === 'forgot_password') {
    $missing = validateRequiredFields($input, ['email']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => 'Email address is required.']);
    }
    try {
        AuthWorkflowService::requestPasswordReset($pdo, (string) $input['email']);
        Response::json(200, [
            'success' => true,
            'message' => 'If an account is registered with that email address, password reset instructions have been sent.',
        ]);
    } catch (\RuntimeException $exception) {
        $status = (int) $exception->getCode();
        Response::json($status >= 400 && $status <= 599 ? $status : 422, [
            'success' => false,
            'message' => $exception->getMessage(),
        ]);
    }
}

if ($action === 'reset_password') {
    $missing = validateRequiredFields($input, ['token', 'password', 'confirmPassword']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    try {
        AuthWorkflowService::resetPasswordWithToken(
            $pdo,
            (string) $input['token'],
            (string) $input['password'],
            (string) $input['confirmPassword']
        );
        Response::json(200, [
            'success' => true,
            'message' => 'Password updated successfully. You may now sign in with your new password.',
            'redirectTo' => $app->url('login.php?state=reset_ok'),
        ]);
    } catch (\RuntimeException $exception) {
        $status = (int) $exception->getCode();
        Response::json($status >= 400 && $status <= 599 ? $status : 422, [
            'success' => false,
            'message' => $exception->getMessage(),
        ]);
    }
}

if ($action === 'resend_verification') {
    $missing = validateRequiredFields($input, ['email']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => 'Email address is required.']);
    }
    AuthWorkflowService::resendVerification($pdo, (string) $input['email']);
    Response::json(200, [
        'success' => true,
        'message' => 'If an unverified account matches that email, a fresh verification link has been sent.',
    ]);
}

if ($action === 'logout') {
    Auth::logout($pdo);
    setcookie('yserf_session_hint', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    Response::json(200, [
        'success' => true,
        'message' => 'Logged out safely.',
        'redirectTo' => $app->url('account-status.php?state=logged_out'),
    ]);
}

// --- Public Submission Endpoints ---
if ($action === 'admission') {
    $missing = validateRequiredFields($input, ['applicantName', 'email', 'phone']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    $reqCourseId = (int) ($input['courseId'] ?? 0);
    $reqProgramId = (int) ($input['programId'] ?? 0);
    if ($reqCourseId <= 0 && $reqProgramId <= 0) {
        Response::json(422, ['success' => false, 'message' => 'Please select a course or program.']);
    }
    if (!filter_var((string) $input['email'], FILTER_VALIDATE_EMAIL)) {
        Response::json(422, ['success' => false, 'message' => 'A valid email address is required.']);
    }

    try {
        // Server-side authoritative pricing calculation (anti-tampering)
        $quote = PricingService::calculateQuote($pdo, [
            'courseId' => $reqCourseId,
            'programId' => $reqProgramId,
            'option' => (string) ($input['enrollmentOption'] ?? ($reqProgramId > 0 ? 'program_bundle' : 'course_only')),
            'promoCode' => (string) ($input['promoCode'] ?? ''),
        ]);
    } catch (\RuntimeException $e) {
        $code = (int) $e->getCode();
        Response::json($code >= 400 && $code <= 599 ? $code : 422, ['success' => false, 'message' => $e->getMessage()]);
    }

    $reference = SerialAllocator::next($pdo, 'YSERF-ADM');
    $payStatus = $quote['final_payable'] <= 0.0 ? 'free' : 'unpaid';
    $stmt = $pdo->prepare(
        'INSERT INTO admission_applications
         (reference, course_id, program_id, enrollment_option, promo_id, promo_code,
          course_fee_snapshot, enrollment_fee_snapshot, cert_fee_snapshot, discount_snapshot, final_payable_snapshot,
          pricing_breakdown_json, applicant_name, guardian_name, mother_name, date_of_birth, email, phone, address,
          status, payment_status, consent_verified)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "submitted", ?, ?)'
    );
    $stmt->execute([
        $reference,
        $quote['course_id'],
        $quote['program_id'],
        $quote['option'],
        $quote['promo_id'],
        $quote['promo_code'],
        $quote['course_tuition'],
        $quote['enrollment_fee'],
        $quote['cert_fee'],
        $quote['total_discount'],
        $quote['final_payable'],
        json_encode($quote, JSON_UNESCAPED_UNICODE),
        Security::cleanText((string) $input['applicantName'], 150),
        isset($input['guardianName']) ? Security::cleanText((string) $input['guardianName'], 150) : null,
        isset($input['motherName']) ? Security::cleanText((string) $input['motherName'], 150) : null,
        !empty($input['dateOfBirth']) ? Security::cleanText((string) $input['dateOfBirth'], 10) : null,
        strtolower(Security::cleanText((string) $input['email'], 190)),
        Security::cleanText((string) $input['phone'], 25),
        isset($input['address']) ? Security::cleanText((string) $input['address'], 255) : null,
        $payStatus,
        !empty($input['consentVerified']) ? 1 : 0,
    ]);
    $appId = (int) $pdo->lastInsertId();
    AuditService::log($pdo, null, 'admission.submit', 'admission_application', $appId, null, [
        'reference' => $reference,
        'option' => $quote['option'],
        'final_payable' => $quote['final_payable'],
    ], 'Public admission submitted with server pricing snapshot');

    Response::json(201, [
        'success' => true,
        'applicationId' => $appId,
        'reference' => $reference,
        'quote' => $quote,
        'razorpayConfigured' => RazorpayClient::isConfigured(),
        'message' => 'Application submitted. Your official pricing summary has been locked.',
    ]);
}

if ($action === 'volunteer') {
    $missing = validateRequiredFields($input, ['fullName', 'email', 'phone', 'consentVerified']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    if (!filter_var((string) $input['email'], FILTER_VALIDATE_EMAIL)) {
        Response::json(422, ['success' => false, 'message' => 'A valid email address is required.']);
    }

    $reference = SerialAllocator::next($pdo, 'YSERF-VAPP');
    $stmt = $pdo->prepare(
        'INSERT INTO volunteer_applications
         (application_ref, full_name, email, phone, skills, availability, consent_verified)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $reference,
        Security::cleanText((string) $input['fullName'], 150),
        strtolower(Security::cleanText((string) $input['email'], 190)),
        Security::cleanText((string) $input['phone'], 25),
        isset($input['skills']) ? Security::cleanText((string) $input['skills'], 2000) : null,
        isset($input['availability']) ? Security::cleanText((string) $input['availability'], 2000) : null,
        !empty($input['consentVerified']) ? 1 : 0,
    ]);

    Response::json(201, [
        'success' => true,
        'reference' => $reference,
        'message' => 'Volunteer application submitted.',
    ]);
}

if ($action === 'enquiry') {
    $missing = validateRequiredFields($input, ['name', 'email', 'subject', 'message']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    if (!filter_var((string) $input['email'], FILTER_VALIDATE_EMAIL)) {
        Response::json(422, ['success' => false, 'message' => 'A valid email address is required.']);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO contact_enquiries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        Security::cleanText((string) $input['name'], 150),
        strtolower(Security::cleanText((string) $input['email'], 190)),
        isset($input['phone']) ? Security::cleanText((string) $input['phone'], 25) : null,
        Security::cleanText((string) $input['subject'], 190),
        Security::cleanMultiline((string) $input['message'], 5000),
    ]);

    Response::json(201, ['success' => true, 'message' => 'Your enquiry has been submitted successfully.']);
}

if ($action === 'donate') {
    $missing = validateRequiredFields($input, ['donorName', 'donorEmail', 'amount', 'campaignId']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    $amount = (float) $input['amount'];
    if ($amount < 100) {
        Response::json(422, ['success' => false, 'message' => 'Minimum contribution is ₹100.']);
    }

    $donorName = Security::cleanText((string) $input['donorName'], 150);
    $donorEmail = strtolower(Security::cleanText((string) $input['donorEmail'], 190));
    $campaignId = (int) $input['campaignId'];
    $pan = strtoupper(Security::cleanText((string) ($input['panNumber'] ?? ''), 20));
    $mode = Security::cleanText((string) ($input['paymentMode'] ?? 'Online'), 40);

    $pdo->beginTransaction();
    try {
        $serial = SerialAllocator::next($pdo, 'YSERF-DON');
        $thanks = 'धन्यवाद: आपके सहयोग से YSERF की शिक्षा, अनुसंधान एवं समाज कल्याण पहलों को संबल प्राप्त हुआ।';
        $currentUser = Auth::user();
        $donorUserId = $currentUser ? (int) $currentUser['id'] : null;

        $pdo->prepare(
            'INSERT INTO donations (receipt_serial, campaign_id, donor_user_id, donor_name, donor_email, pan_number, amount, payment_mode, thanks_message, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "completed")'
        )->execute([$serial, $campaignId, $donorUserId, $donorName, $donorEmail, $pan ?: null, $amount, $mode, $thanks]);

        $pdo->prepare('UPDATE donation_campaigns SET raised_amount = raised_amount + ? WHERE id = ?')->execute([$amount, $campaignId]);

        $is80gEnabled = (string) ($pdo->query("SELECT setting_value FROM org_settings WHERE setting_key='80g_enabled' LIMIT 1")->fetchColumn() ?: '0') === '1';
        $receiptDocType = $is80gEnabled ? '80G Donation Receipt (दान रसीद)' : 'General Donation Receipt (दान रसीद)';

        $token = SerialAllocator::verificationToken();
        $pdo->prepare(
            'INSERT INTO documents (user_id, document_type, serial_number, verification_token, holder_name, template_theme, status, approved_information)
             VALUES (?, ?, ?, ?, ?, "gold", "issued", ?)'
        )->execute([
            $donorUserId,
            $receiptDocType,
            $serial,
            $token,
            $donorName,
            json_encode(['amount' => $amount, 'campaign_id' => $campaignId, 'pan' => $pan], JSON_UNESCAPED_UNICODE),
        ]);

        $pdo->commit();
        Response::json(201, [
            'success' => true,
            'serial' => $serial,
            'donorName' => $donorName,
            'amount' => $amount,
            'message' => 'Donation recorded and receipt issued.',
        ]);
    } catch (\Throwable $e) {
        $pdo->rollBack();
        Response::json(500, ['success' => false, 'message' => 'Unable to process donation right now.']);
    }
}

if ($action === 'event_register') {
    $missing = validateRequiredFields($input, ['eventId', 'participantName', 'email']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    $eventId = (int) $input['eventId'];
    $pdo->beginTransaction();
    try {
        $evtStmt = $pdo->prepare('SELECT seats_available FROM events WHERE id = ? FOR UPDATE');
        $evtStmt->execute([$eventId]);
        $seats = $evtStmt->fetchColumn();
        if ($seats === false || (int) $seats <= 0) {
            $pdo->rollBack();
            Response::json(409, ['success' => false, 'message' => 'No seats remaining for this event.']);
        }
        $pdo->prepare(
            'INSERT INTO event_registrations (event_id, participant_name, email, phone, role_type) VALUES (?, ?, ?, ?, ?)'
        )->execute([
            $eventId,
            Security::cleanText((string) $input['participantName'], 150),
            strtolower(Security::cleanText((string) $input['email'], 190)),
            Security::cleanText((string) ($input['phone'] ?? ''), 25),
            Security::cleanText((string) ($input['roleType'] ?? 'Participant'), 60),
        ]);
        $pdo->prepare('UPDATE events SET seats_available = seats_available - 1 WHERE id = ?')->execute([$eventId]);
        $pdo->commit();
        Response::json(201, ['success' => true, 'message' => 'Registration confirmed! Your seat has been reserved.']);
    } catch (\Throwable) {
        $pdo->rollBack();
        Response::json(500, ['success' => false, 'message' => 'Unable to register for event.']);
    }
}

if ($action === 'award_nominate') {
    $missing = validateRequiredFields($input, ['categoryId', 'nomineeName', 'email', 'citation']);
    if ($missing) {
        Response::json(422, ['success' => false, 'message' => "Missing required field: {$missing}"]);
    }
    $pdo->prepare(
        'INSERT INTO award_nominations (category_id, nominee_name, email, citation, status) VALUES (?, ?, ?, ?, "nominated")'
    )->execute([
        (int) $input['categoryId'],
        Security::cleanText((string) $input['nomineeName'], 150),
        strtolower(Security::cleanText((string) $input['email'], 190)),
        Security::cleanMultiline((string) $input['citation'], 2000),
    ]);
    Response::json(201, ['success' => true, 'message' => 'Award nomination submitted for Jury evaluation.']);
}

if ($action === 'change_password') {
    $authUser = AuthMiddleware::requireUser($request, true);
    $currentPw = (string) ($input['currentPassword'] ?? '');
    $newPw = (string) ($input['newPassword'] ?? '');
    $confirmPw = (string) ($input['confirmPassword'] ?? '');

    if ($currentPw === '' || mb_strlen($newPw) < 8 || !preg_match('/[A-Za-z]/', $newPw) || !preg_match('/\d/', $newPw)) {
        Response::json(422, ['success' => false, 'message' => 'New password must be at least 8 characters and include at least one letter and one number.']);
    }
    if ($newPw !== $confirmPw) {
        Response::json(422, ['success' => false, 'message' => 'New password and confirmation password do not match.']);
    }
    if ($newPw === $currentPw) {
        Response::json(422, ['success' => false, 'message' => 'New password must be different from your current temporary password.']);
    }

    $uid = (int) $authUser['id'];
    $pwStmt = $pdo->prepare('SELECT password_hash, email FROM users WHERE id = ? LIMIT 1');
    $pwStmt->execute([$uid]);
    $uRow = $pwStmt->fetch();
    if (!$uRow || !password_verify($currentPw, (string) $uRow['password_hash'])) {
        Response::json(401, ['success' => false, 'message' => 'Current password is incorrect.']);
    }

    $pdo->prepare('UPDATE users SET password_hash = ?, must_change_password = 0, password_changed_at = NOW(), failed_login_attempts = 0, locked_until = NULL WHERE id = ?')
        ->execute([password_hash($newPw, PASSWORD_DEFAULT), $uid]);

    session_regenerate_id(true);
    $_SESSION['user']['must_change_password'] = false;

    AuditService::security($pdo, $uid, 'password_changed', 'change-password', (string) $uRow['email'], 'success', 'Mandatory password change completed');
    AuditService::log($pdo, $uid, 'user.password_change', 'user', $uid, null, null, 'User updated password');

    $nextUrl = !empty($authUser['needs_role_selection'])
        ? $app->url('workspace.php')
        : (($authUser['role_slug'] ?? '') === 'public_user' ? $app->url('index.php') : $app->url('portal.php'));

    Response::json(200, [
        'success' => true,
        'message' => 'Password updated successfully.',
        'redirectTo' => $nextUrl,
    ]);
}

if ($action === 'razorpay_create_order') {
    $purpose = in_array($input['purpose'] ?? '', ['donation', 'course_fee', 'program_fee', 'event_fee'], true) ? (string) $input['purpose'] : 'donation';
    $refId = (int) ($input['referenceId'] ?? 0);
    $currentUser = Auth::user();
    if ($refId <= 0) {
        Response::json(422, ['success' => false, 'message' => 'Valid reference ID is required.']);
    }

    // Server-side authoritative amount lookup for course/program fees (prevents client price tampering)
    if (in_array($purpose, ['course_fee', 'program_fee'], true)) {
        $admStmt = $pdo->prepare('SELECT id, reference, final_payable_snapshot, payment_status FROM admission_applications WHERE id = ? LIMIT 1');
        $admStmt->execute([$refId]);
        $admRow = $admStmt->fetch();
        if (!$admRow) {
            Response::json(404, ['success' => false, 'message' => 'Admission application not found for payment.']);
        }
        $suppliedRef = strtoupper(Security::cleanText((string) ($input['admissionReference'] ?? ''), 60));
        if (!$currentUser && ($suppliedRef === '' || !hash_equals(strtoupper((string) $admRow['reference']), $suppliedRef))) {
            Response::json(403, ['success' => false, 'message' => 'Valid admission reference verification is required for online payment.']);
        }
        if ($admRow['payment_status'] === 'paid') {
            Response::json(409, ['success' => false, 'message' => 'Fee for this admission is already paid.']);
        }
        $amountInr = (float) $admRow['final_payable_snapshot'];
        if ($amountInr < 1) {
            Response::json(422, ['success' => false, 'message' => 'This enrollment is FREE or has zero payable balance.']);
        }
    } else {
        if (!$currentUser) {
            Response::json(401, ['success' => false, 'message' => 'Authentication is required for this payment order.']);
        }
        $amountInr = (float) ($input['amount'] ?? 0);
        if ($amountInr < 1) {
            Response::json(422, ['success' => false, 'message' => 'Valid payment amount is required.']);
        }
    }

    $amountPaise = (int) round($amountInr * 100);
    $internalRef = SerialAllocator::next($pdo, 'YSERF-ORD');

    try {
        $rzpOrder = RazorpayClient::createOrder($amountPaise, 'INR', $internalRef, ['purpose' => $purpose, 'reference_id' => $refId]);
        $pdo->prepare('INSERT INTO payment_orders (internal_ref, razorpay_order_id, purpose, reference_id, user_id, amount_paise, currency, status) VALUES (?, ?, ?, ?, ?, ?, "INR", "pending")')
            ->execute([$internalRef, (string) $rzpOrder['id'], $purpose, $refId, $currentUser ? (int) $currentUser['id'] : null, $amountPaise]);
        $orderIdDb = (int) $pdo->lastInsertId();
        if (in_array($purpose, ['course_fee', 'program_fee'], true)) {
            $pdo->prepare('UPDATE admission_applications SET payment_order_id = ?, payment_status = "pending" WHERE id = ?')->execute([$orderIdDb, $refId]);
        }

        Response::json(201, [
            'success' => true,
            'orderId' => (string) $rzpOrder['id'],
            'internalRef' => $internalRef,
            'amountPaise' => $amountPaise,
            'currency' => 'INR',
            'keyId' => RazorpayClient::keyId(),
        ]);
    } catch (\RuntimeException $e) {
        Response::json($e->getCode() >= 400 && $e->getCode() <= 599 ? $e->getCode() : 502, ['success' => false, 'message' => $e->getMessage()]);
    }
}

if ($action === 'razorpay_verify') {
    $rzpOrderId = Security::cleanText((string) ($input['razorpay_order_id'] ?? ''), 80);
    $rzpPayId = Security::cleanText((string) ($input['razorpay_payment_id'] ?? ''), 80);
    $rzpSig = Security::cleanText((string) ($input['razorpay_signature'] ?? ''), 255);

    if (!RazorpayClient::verifyPaymentSignature($rzpOrderId, $rzpPayId, $rzpSig)) {
        Response::json(400, ['success' => false, 'message' => 'Payment signature verification failed.']);
    }

    $pdo->beginTransaction();
    try {
        $ordStmt = $pdo->prepare('SELECT * FROM payment_orders WHERE razorpay_order_id = ? LIMIT 1 FOR UPDATE');
        $ordStmt->execute([$rzpOrderId]);
        $ord = $ordStmt->fetch();
        if (!$ord) {
            $pdo->rollBack();
            Response::json(404, ['success' => false, 'message' => 'Payment order not found.']);
        }
        if ($ord['status'] === 'captured') {
            $pdo->commit();
            Response::json(200, ['success' => true, 'idempotent' => true, 'message' => 'Payment already verified.']);
        }

        $pdo->prepare('INSERT IGNORE INTO payment_transactions (order_id, razorpay_payment_id, razorpay_signature, signature_verified, amount_paise, status, captured_at) VALUES (?, ?, ?, 1, ?, "captured", NOW())')
            ->execute([(int) $ord['id'], $rzpPayId, $rzpSig, (int) $ord['amount_paise']]);
        $pdo->prepare('UPDATE payment_orders SET status = "captured" WHERE id = ?')->execute([(int) $ord['id']]);
        if (in_array($ord['purpose'], ['course_fee', 'program_fee'], true)) {
            $pdo->prepare('UPDATE admission_applications SET payment_status = "paid" WHERE id = ?')->execute([(int) $ord['reference_id']]);
        }
        $pdo->commit();
        Response::json(200, ['success' => true, 'message' => 'Payment verified and captured.']);
    } catch (\Throwable) {
        $pdo->rollBack();
        Response::json(500, ['success' => false, 'message' => 'Unable to verify payment.']);
    }
}

// --- Authenticated ERP API Endpoints ---
$user = AuthMiddleware::requireUser($request);
$userId = (int) $user['id'];

if ($action === 'approve_admission') {
    PermissionMiddleware::require($pdo, $user, 'admission.manage');
    $appId = (int) ($input['applicationId'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM admission_applications WHERE id = ? LIMIT 1');
    $stmt->execute([$appId]);
    $row = $stmt->fetch();
    if (!$row) {
        Response::json(404, ['success' => false, 'message' => 'Admission application not found.']);
    }

    $pdo->beginTransaction();
    try {
        $regNo = 'YSERF/' . date('Y') . '/STU/' . str_pad((string) $appId, 4, '0', STR_PAD_LEFT);
        $enrNo = 'YSF/' . date('y') . '/ENR/' . str_pad((string) $appId, 4, '0', STR_PAD_LEFT);

        $courseStmt = $pdo->prepare('SELECT department_id FROM courses WHERE id = ?');
        $courseStmt->execute([(int) $row['course_id']]);
        $deptId = $courseStmt->fetchColumn() ?: null;

        $pdo->prepare(
            'INSERT INTO students (admission_id, registration_no, enrollment_no, full_name, father_name, mother_name, dob, email, phone, address, course_id, department_id, centre_name, workflow_step, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "YSERF Main Centre, Kanpur Nagar", 4, "active")'
        )->execute([
            $appId, $regNo, $enrNo, $row['applicant_name'], $row['guardian_name'], $row['mother_name'],
            $row['date_of_birth'], $row['email'], $row['phone'], $row['address'], $row['course_id'], $deptId,
        ]);
        $studentId = (int) $pdo->lastInsertId();

        $pdo->prepare(
            'INSERT IGNORE INTO enrolments (student_id, course_id, program_id, enrollment_option, agreed_fee, paid_amount, pricing_snapshot_json, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, "active")'
        )->execute([
            $studentId,
            (int) $row['course_id'],
            !empty($row['program_id']) ? (int) $row['program_id'] : null,
            (string) ($row['enrollment_option'] ?? 'course_only'),
            (float) ($row['final_payable_snapshot'] ?? 0),
            ($row['payment_status'] ?? '') === 'paid' ? (float) ($row['final_payable_snapshot'] ?? 0) : 0.00,
            $row['pricing_breakdown_json'] ?? null,
        ]);

        // Create immutable fee account ledger reflecting exact locked admission fee
        $lockedTotal = max(0.0, (float) ($row['final_payable_snapshot'] ?? 0) + (float) ($row['discount_snapshot'] ?? 0));
        $lockedDisc = max(0.0, (float) ($row['discount_snapshot'] ?? 0));
        $lockedPaid = ($row['payment_status'] ?? '') === 'paid' ? max(0.0, (float) ($row['final_payable_snapshot'] ?? 0)) : 0.00;
        $feeStatus = ($lockedTotal - $lockedDisc <= 0.0 || $lockedPaid >= ($lockedTotal - $lockedDisc)) ? 'paid' : ($lockedPaid > 0.0 ? 'partial' : 'pending');
        $pdo->prepare(
            'INSERT INTO student_fee_accounts (student_id, course_id, total_fee, discount_amount, waiver_reason, paid_amount, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $studentId,
            (int) ($row['course_id'] ?: 1),
            $lockedTotal,
            $lockedDisc,
            !empty($row['promo_code']) ? ('Promo/Scholarship: ' . $row['promo_code']) : null,
            $lockedPaid,
            $feeStatus,
        ]);

        $pdo->prepare('UPDATE admission_applications SET status = "approved", reviewed_by = ?, reviewed_at = NOW() WHERE id = ?')
            ->execute([$userId, $appId]);

        $idSerial = SerialAllocator::next($pdo, 'YSERF-IDC');
        $pdo->prepare(
            'INSERT INTO documents (student_id, document_type, serial_number, verification_token, holder_name, template_theme, status, issued_by)
             VALUES (?, "Student ID Card", ?, ?, ?, "navy", "issued", ?)'
        )->execute([$studentId, $idSerial, SerialAllocator::verificationToken(), $row['applicant_name'], $userId]);

        AuditService::log($pdo, $userId, 'admission.approve', 'admission_application', $appId, ['status' => $row['status']], ['status' => 'approved', 'student_id' => $studentId], 'Approved and registered student');
        $pdo->commit();
        Response::json(200, ['success' => true, 'message' => "Approved! Registered as {$regNo} with ID Card {$idSerial}."]);
    } catch (\Throwable $e) {
        $pdo->rollBack();
        Response::json(500, ['success' => false, 'message' => 'Approval failed: ' . $e->getMessage()]);
    }
}

if ($action === 'issue_document') {
    PermissionMiddleware::require($pdo, $user, 'document.issue');
    $docType = Security::cleanText((string) ($input['documentType'] ?? 'Course Completion Certificate'), 100);
    $holder = Security::cleanText((string) ($input['holderName'] ?? ''), 150);
    $theme = Security::cleanText((string) ($input['theme'] ?? 'gold'), 30);
    $studentId = !empty($input['studentId']) ? (int) $input['studentId'] : null;

    if ($studentId !== null && !\Yserf\Policies\AccessPolicy::canAccessStudentRecord($pdo, $user, $studentId)) {
        Response::json(403, ['success' => false, 'message' => 'Access denied for the selected student record.']);
    }

    if ($holder === '') {
        Response::json(422, ['success' => false, 'message' => 'Holder name is required.']);
    }
    if (stripos($docType, 'degree') !== false || stripos($docType, 'diploma') !== false) {
        Response::json(403, ['success' => false, 'message' => 'Degree/Diploma issuance is strictly disabled until statutory authority is documented.']);
    }

    $prefixMap = [
        'Student ID Card' => 'YSERF-IDC',
        'Student Registration Certificate' => 'YSERF-REG',
        'Examination Marksheet' => 'YSERF-MKS',
        'FDP Certificate' => 'YSERF-FDP',
        'Seminar Certificate' => 'YSERF-SEM',
        'Publication Certificate' => 'YSERF-PUB',
        'Internship Certificate' => 'YSERF-INT',
        'Character Certificate' => 'YSERF-CHR',
    ];
    $prefix = $prefixMap[$docType] ?? 'YSERF-CRT';
    $serial = SerialAllocator::next($pdo, $prefix);

    $pdo->prepare(
        'INSERT INTO documents (student_id, document_type, serial_number, verification_token, holder_name, template_theme, status, issued_by, approved_information)
         VALUES (?, ?, ?, ?, ?, ?, "issued", ?, ?)'
    )->execute([
        $studentId,
        $docType,
        $serial,
        SerialAllocator::verificationToken(),
        $holder,
        $theme,
        $userId,
        json_encode(['notes' => Security::cleanText((string) ($input['notes'] ?? ''), 255)], JSON_UNESCAPED_UNICODE),
    ]);
    $docId = (int) $pdo->lastInsertId();
    DocumentStudioService::logRevision($pdo, $docId, 'issued', 'Issued via Document Studio', $userId);
    AuditService::log($pdo, $userId, 'document.issue', 'document', $docId, null, ['serial' => $serial, 'type' => $docType], 'Issued via Document Studio');
    Response::json(201, ['success' => true, 'serial' => $serial, 'message' => "Issued {$docType} ({$serial})."]);
}

if ($action === 'revoke_document') {
    PermissionMiddleware::require($pdo, $user, 'document.issue');
    $serial = strtoupper(Security::cleanText((string) ($input['serialNumber'] ?? ''), 80));
    $reason = Security::cleanText((string) ($input['reason'] ?? 'Revoked by administration'), 255);
    $pdo->prepare('UPDATE documents SET status = "revoked", revoked_at = NOW(), revoked_reason = ? WHERE serial_number = ?')
        ->execute([$reason, $serial]);
    AuditService::log($pdo, $userId, 'document.revoke', 'document', null, ['status' => 'issued'], ['status' => 'revoked', 'serial' => $serial], $reason);
    Response::json(200, ['success' => true, 'message' => "Document {$serial} marked as revoked."]);
}

if ($action === 'approve_item') {
    PermissionMiddleware::require($pdo, $user, 'approvals.manage');
    $id = (int) ($input['approvalId'] ?? 0);
    $decision = ($input['decision'] ?? '') === 'rejected' ? 'rejected' : 'approved';
    $notes = Security::cleanText((string) ($input['notes'] ?? ''), 255);
    $pdo->prepare('UPDATE approvals SET status = ?, decision_by = ?, decision_notes = ?, decided_at = NOW() WHERE id = ?')
        ->execute([$decision, $userId, $notes, $id]);
    AuditService::log($pdo, $userId, 'approval.' . $decision, 'approval', $id, null, ['decision' => $decision], $notes);
    Response::json(200, ['success' => true, 'message' => "Approval #{$id} marked {$decision}."]);
}

Response::json(404, ['success' => false, 'message' => 'Unknown API action.']);

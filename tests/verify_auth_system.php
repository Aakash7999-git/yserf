<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();

$baseUrl = rtrim((string) $app->config('base_url'), '/') ?: 'http://127.0.0.1:8000';
$passed = 0;
$failed = 0;
$cleanupEmails = [];

function testAssert(bool $cond, string $label, string $detail = ''): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "[PASS] {$label}" . ($detail !== '' ? " ({$detail})" : '') . PHP_EOL;
    } else {
        $failed++;
        echo "[FAIL] {$label}" . ($detail !== '' ? " ({$detail})" : '') . PHP_EOL;
    }
}

function httpReq(string $url, string $method = 'GET', $body = null, ?string $cookieFile = null, array $headers = []): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_TIMEOUT => 15,
    ]);
    if ($cookieFile !== null) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    }
    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    $res = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $redirect = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
    curl_close($ch);
    return ['status' => $status, 'body' => (string) $res, 'redirect' => $redirect];
}

function fetchCsrf(string $baseUrl, string $cookieFile): string
{
    $r = httpReq("{$baseUrl}/api.php?action=csrf", 'GET', null, $cookieFile);
    $j = json_decode($r['body'], true);
    return (string) ($j['csrfToken'] ?? '');
}

function apiJson(string $baseUrl, string $action, array $payload, string $cookieFile): array
{
    return httpReq(
        "{$baseUrl}/api.php?action={$action}",
        'POST',
        json_encode($payload),
        $cookieFile,
        ['Content-Type: application/json', 'Accept: application/json']
    );
}

function latestMailTokenFor(string $email, string $pathSegment): ?string
{
    $logFile = dirname(__DIR__) . '/storage/logs/mail_preview.log';
    if (!is_file($logFile)) {
        return null;
    }
    $lines = array_reverse(file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []);
    foreach ($lines as $line) {
        $entry = json_decode($line, true);
        if (!is_array($entry) || strtolower((string) ($entry['to'] ?? '')) !== strtolower($email)) {
            continue;
        }
        if (preg_match('#' . preg_quote($pathSegment, '#') . '\?token=([a-f0-9]{64})#', (string) ($entry['body'] ?? ''), $m)) {
            return $m[1];
        }
    }
    return null;
}

$cookieDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'yserf_auth_test_' . uniqid();
mkdir($cookieDir, 0775, true);

try {
    // 1. All 10 Authentication Page Endpoints & Bilingual Support
    $pageChecks = [
        ['login.php', 200, 'Sign In'],
        ['login.php?lang=hi', 200, 'साइन इन'],
        ['register.php', 200, 'Registration Category'],
        ['register.php?lang=hi', 200, 'नया YSERF खाता'],
        ['forgot-password.php', 200, 'Forgot Your Password'],
        ['reset-password.php', 200, 'Invalid or Expired Reset Link'],
        ['verify-email.php', 200, 'Verify Your Email Address'],
        ['account-status.php?state=pending_verification', 200, 'Verify Your Email Address'],
        ['account-status.php?state=pending_approval', 200, 'Account Pending Approval'],
        ['account-status.php?state=suspended', 200, 'Your Account Is Suspended'],
        ['account-status.php?state=rejected', 200, 'Account Application Rejected'],
        ['account-status.php?state=locked', 200, 'Account Temporarily Locked'],
        ['account-status.php?state=logged_out', 200, 'You Have Been Signed Out'],
        ['account-status.php?state=expired', 200, 'Your Session Has Expired'],
        ['unauthorized.php', 403, 'Unauthorized Access Blocked'],
    ];
    foreach ($pageChecks as [$path, $expectedCode, $needle]) {
        $res = httpReq("{$baseUrl}/{$path}");
        testAssert(
            $res['status'] === $expectedCode && str_contains($res['body'], $needle),
            "Auth Page {$path}",
            "HTTP {$res['status']}"
        );
    }

    // 2. Privileged Self-Registration Blocking
    $guestCookie = $cookieDir . '/guest.txt';
    $csrf = fetchCsrf($baseUrl, $guestCookie);
    foreach (['super_admin', 'board_trustee', 'accounts'] as $privRole) {
        $r = apiJson($baseUrl, 'register', [
            'csrfToken' => $csrf,
            'roleSlug' => $privRole,
            'name' => 'Test Hacker',
            'email' => "priv_{$privRole}@yserf-test.org",
            'phone' => '9876543210',
            'password' => 'Pass@2026!',
            'confirmPassword' => 'Pass@2026!',
            'consentTerms' => true,
            'consentPrivacy' => true,
        ], $guestCookie);
        testAssert($r['status'] === 403, "Public self-registration blocked for {$privRole}", "HTTP {$r['status']}");
    }

    // 3. Full Faculty Registration -> Email Verification -> Pending Approval -> Admin Approval -> Active Login -> Suspend
    $ts = time();
    $facEmail = "auth_test_fac_{$ts}@yserf-test.org";
    $cleanupEmails[] = $facEmail;

    $regRes = apiJson($baseUrl, 'register', [
        'csrfToken' => $csrf,
        'roleSlug' => 'faculty',
        'name' => 'Dr. Test Faculty',
        'email' => $facEmail,
        'phone' => '9876543211',
        'departmentId' => 1,
        'qualification' => 'PhD Applied Computing',
        'password' => 'Faculty@2026',
        'confirmPassword' => 'Faculty@2026',
        'consentTerms' => true,
        'consentPrivacy' => true,
    ], $guestCookie);
    $regJson = json_decode($regRes['body'], true);
    testAssert($regRes['status'] === 201 && !empty($regJson['applicationRef']), 'Faculty registration succeeds (pending_verification)', $regJson['applicationRef'] ?? $regRes['body']);

    // Duplicate registration rejected
    $dupRes = apiJson($baseUrl, 'register', [
        'csrfToken' => $csrf,
        'roleSlug' => 'faculty',
        'name' => 'Dr. Duplicate',
        'email' => $facEmail,
        'phone' => '9876543211',
        'departmentId' => 1,
        'qualification' => 'PhD',
        'password' => 'Faculty@2026',
        'confirmPassword' => 'Faculty@2026',
        'consentTerms' => true,
        'consentPrivacy' => true,
    ], $guestCookie);
    testAssert($dupRes['status'] === 409, 'Duplicate email registration rejected with 409', "HTTP {$dupRes['status']}");

    // Login before verification blocked
    $facCookie = $cookieDir . '/fac.txt';
    $facCsrf = fetchCsrf($baseUrl, $facCookie);
    $preVerifyLogin = apiJson($baseUrl, 'login', [
        'csrfToken' => $facCsrf,
        'email' => $facEmail,
        'password' => 'Faculty@2026',
    ], $facCookie);
    $preVerifyJson = json_decode($preVerifyLogin['body'], true);
    testAssert(
        $preVerifyLogin['status'] === 403 && ($preVerifyJson['accountState'] ?? '') === 'pending_verification',
        'Unverified account login blocked with pending_verification state',
        $preVerifyJson['accountState'] ?? ''
    );

    // Email verification transitions faculty to pending_approval
    $verifyToken = latestMailTokenFor($facEmail, 'verify-email.php');
    testAssert($verifyToken !== null, 'Verification link logged for test faculty');
    $verifyPage = httpReq("{$baseUrl}/verify-email.php?token=" . urlencode((string) $verifyToken));
    testAssert($verifyPage['status'] === 200 && str_contains($verifyPage['body'], 'Pending Approval'), 'Faculty email verification moves account to Pending Approval');

    // Login before admin approval blocked
    $preApproveLogin = apiJson($baseUrl, 'login', [
        'csrfToken' => $facCsrf,
        'email' => $facEmail,
        'password' => 'Faculty@2026',
    ], $facCookie);
    $preApproveJson = json_decode($preApproveLogin['body'], true);
    testAssert(
        $preApproveLogin['status'] === 403 && ($preApproveJson['accountState'] ?? '') === 'pending_approval',
        'Pending-approval faculty blocked on login',
        $preApproveJson['accountState'] ?? ''
    );

    // Super Admin approves registration application
    $adminCookie = $cookieDir . '/admin.txt';
    $adminCsrf = fetchCsrf($baseUrl, $adminCookie);
    $adminLogin = apiJson($baseUrl, 'login', [
        'csrfToken' => $adminCsrf,
        'email' => 'admin@yserf.org',
        'password' => 'Yserf@2026!',
    ], $adminCookie);
    testAssert($adminLogin['status'] === 200, 'Super Admin signs in for User & Approval management');

    $appId = (int) $pdo->query("SELECT ra.id FROM registration_applications ra JOIN users u ON u.id = ra.user_id WHERE LOWER(u.email) = " . $pdo->quote($facEmail) . " LIMIT 1")->fetchColumn();
    $facUserId = (int) $pdo->query("SELECT id FROM users WHERE LOWER(email) = " . $pdo->quote($facEmail) . " LIMIT 1")->fetchColumn();
    testAssert($appId > 0 && $facUserId > 0, 'Registration application persisted in MySQL');

    $approvePost = httpReq(
        "{$baseUrl}/portal.php?module=admin&section=users",
        'POST',
        http_build_query([
            'csrfToken' => $adminCsrf,
            'op' => 'approve_registration',
            'application_id' => $appId,
        ]),
        $adminCookie
    );
    testAssert($approvePost['status'] === 302 || $approvePost['status'] === 200, 'Super Admin approves registration via portal');

    // Now approved faculty logs in cleanly
    $approvedLogin = apiJson($baseUrl, 'login', [
        'csrfToken' => $facCsrf,
        'email' => $facEmail,
        'password' => 'Faculty@2026',
    ], $facCookie);
    $approvedJson = json_decode($approvedLogin['body'], true);
    testAssert($approvedLogin['status'] === 200 && !empty($approvedJson['success']), 'Approved faculty can sign in cleanly');

    $facPortal = httpReq("{$baseUrl}/portal.php", 'GET', null, $facCookie);
    testAssert($facPortal['status'] === 200 && str_contains($facPortal['body'], 'Dr. Test Faculty'), 'Approved faculty renders Faculty Dashboard');

    // Admin suspends faculty -> blocked on login
    httpReq(
        "{$baseUrl}/portal.php?module=admin&section=users",
        'POST',
        http_build_query([
            'csrfToken' => $adminCsrf,
            'op' => 'update_user_status',
            'target_user_id' => $facUserId,
            'new_status' => 'suspended',
            'reason' => 'Automated suspension test',
        ]),
        $adminCookie
    );
    $suspCookie = $cookieDir . '/susp.txt';
    $suspCsrf = fetchCsrf($baseUrl, $suspCookie);
    $suspLogin = apiJson($baseUrl, 'login', [
        'csrfToken' => $suspCsrf,
        'email' => $facEmail,
        'password' => 'Faculty@2026',
    ], $suspCookie);
    $suspJson = json_decode($suspLogin['body'], true);
    testAssert(
        $suspLogin['status'] === 403 && ($suspJson['accountState'] ?? '') === 'suspended',
        'Suspended user blocked from signing in',
        $suspJson['accountState'] ?? ''
    );

    // Non-revealing status on wrong password for suspended user (must return 401, not 403!)
    $wrongPwdSusp = apiJson($baseUrl, 'login', [
        'csrfToken' => $suspCsrf,
        'email' => $facEmail,
        'password' => 'WrongPassword123',
    ], $suspCookie);
    testAssert($wrongPwdSusp['status'] === 401, 'Wrong password on suspended user returns uniform 401 (no enumeration)', "HTTP {$wrongPwdSusp['status']}");

    // 4. Forgot Password & Single-Use Reset Password Token Flow (also reactivates via admin first)
    httpReq(
        "{$baseUrl}/portal.php?module=admin&section=users",
        'POST',
        http_build_query([
            'csrfToken' => $adminCsrf,
            'op' => 'update_user_status',
            'target_user_id' => $facUserId,
            'new_status' => 'active',
            'reason' => 'Reactivated for reset test',
        ]),
        $adminCookie
    );

    $forgotKnown = apiJson($baseUrl, 'forgot_password', ['csrfToken' => $suspCsrf, 'email' => $facEmail], $suspCookie);
    $forgotUnknown = apiJson($baseUrl, 'forgot_password', ['csrfToken' => $suspCsrf, 'email' => 'does_not_exist@yserf-test.org'], $suspCookie);
    testAssert(
        $forgotKnown['status'] === 200 && $forgotUnknown['status'] === 200 && $forgotKnown['body'] === $forgotUnknown['body'],
        'Forgot password returns uniform non-revealing response for known and unknown emails'
    );

    $resetToken = latestMailTokenFor($facEmail, 'reset-password.php');
    testAssert($resetToken !== null, 'Reset token dispatched for test user');
    $resetFormPage = httpReq("{$baseUrl}/reset-password.php?token=" . urlencode((string) $resetToken));
    testAssert($resetFormPage['status'] === 200 && str_contains($resetFormPage['body'], 'Create a New Password'), 'Valid reset token displays reset password form');

    $resetSubmit = apiJson($baseUrl, 'reset_password', [
        'csrfToken' => $suspCsrf,
        'token' => $resetToken,
        'password' => 'FacultyNew@2026',
        'confirmPassword' => 'FacultyNew@2026',
    ], $suspCookie);
    testAssert($resetSubmit['status'] === 200, 'Password reset completes via single-use token', "HTTP {$resetSubmit['status']} {$resetSubmit['body']}");

    $reuseReset = apiJson($baseUrl, 'reset_password', [
        'csrfToken' => $suspCsrf,
        'token' => $resetToken,
        'password' => 'AnotherPass@2026',
        'confirmPassword' => 'AnotherPass@2026',
    ], $suspCookie);
    testAssert($reuseReset['status'] === 410, 'Used reset token rejected on second attempt (single-use)', "HTTP {$reuseReset['status']}");

    $loginNewPwd = apiJson($baseUrl, 'login', [
        'csrfToken' => $suspCsrf,
        'email' => $facEmail,
        'password' => 'FacultyNew@2026',
    ], $suspCookie);
    testAssert($loginNewPwd['status'] === 200, 'Login succeeds with newly reset password');

    // 5. Public User Registration Immediate Activation & Dashboard
    $pubEmail = "auth_test_pub_{$ts}@yserf-test.org";
    $cleanupEmails[] = $pubEmail;
    $pubReg = apiJson($baseUrl, 'register', [
        'csrfToken' => $csrf,
        'roleSlug' => 'public_user',
        'name' => 'Public Test Citizen',
        'email' => $pubEmail,
        'phone' => '9876543299',
        'password' => 'Citizen@2026',
        'confirmPassword' => 'Citizen@2026',
        'consentTerms' => true,
        'consentPrivacy' => true,
    ], $guestCookie);
    testAssert($pubReg['status'] === 201, 'Public User registration created');

    $pubVerifyToken = latestMailTokenFor($pubEmail, 'verify-email.php');
    $pubVerifyRes = httpReq("{$baseUrl}/verify-email.php?token=" . urlencode((string) $pubVerifyToken));
    testAssert($pubVerifyRes['status'] === 200 && str_contains($pubVerifyRes['body'], 'Account Active'), 'Public User auto-activates upon email verification');

    $pubCookie = $cookieDir . '/pub.txt';
    $pubCsrf = fetchCsrf($baseUrl, $pubCookie);
    $pubLogin = apiJson($baseUrl, 'login', [
        'csrfToken' => $pubCsrf,
        'email' => $pubEmail,
        'password' => 'Citizen@2026',
    ], $pubCookie);
    testAssert($pubLogin['status'] === 200, 'Verified Public User logs in');
    $pubPortal = httpReq("{$baseUrl}/portal.php", 'GET', null, $pubCookie);
    testAssert($pubPortal['status'] === 302 && str_contains($pubPortal['redirect'], 'index.php'), 'Public User is redirected to public website instead of ERP dashboard', "HTTP {$pubPortal['status']}");

    // 6. Multi-Role Workspace Selection (`hod@yserf.org`)
    $hodCookie = $cookieDir . '/hod.txt';
    $hodCsrf = fetchCsrf($baseUrl, $hodCookie);
    $hodLogin = apiJson($baseUrl, 'login', [
        'csrfToken' => $hodCsrf,
        'email' => 'hod@yserf.org',
        'password' => 'Yserf@2026!',
    ], $hodCookie);
    $hodJson = json_decode($hodLogin['body'], true);
    testAssert($hodLogin['status'] === 200 && !empty($hodJson['needsRoleSelection']), 'Multi-role user triggered workspace selector');
    $wsPage = httpReq("{$baseUrl}/workspace.php", 'GET', null, $hodCookie);
    testAssert($wsPage['status'] === 200 && str_contains($wsPage['body'], 'Department Head'), 'Workspace page displays authorized roles');

    // 7. Logout & Session Expiry Handling
    $logoutRes = apiJson($baseUrl, 'logout', ['csrfToken' => $pubCsrf], $pubCookie);
    $logoutJson = json_decode($logoutRes['body'], true);
    testAssert($logoutRes['status'] === 200 && str_contains((string) ($logoutJson['redirectTo'] ?? ''), 'logged_out'), 'Logout clears session and returns logged_out confirmation target');
    $afterLogoutPortal = httpReq("{$baseUrl}/portal.php", 'GET', null, $pubCookie);
    testAssert($afterLogoutPortal['status'] === 302 && str_contains($afterLogoutPortal['redirect'], 'login.php'), 'Portal access after logout redirects to login');

    // Session expired hint check
    $expiredCheck = httpReq("{$baseUrl}/portal.php", 'GET', null, null, ['Cookie: yserf_session_hint=1']);
    testAssert($expiredCheck['status'] === 302 && str_contains($expiredCheck['redirect'], 'state=expired'), 'Expired session hint redirects cleanly to session expired status screen');
} finally {
    // Cleanup temporary test accounts & files
    foreach ($cleanupEmails as $em) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = ? LIMIT 1');
        $stmt->execute([strtolower($em)]);
        $uid = (int) $stmt->fetchColumn();
        if ($uid > 0) {
            $pdo->prepare('DELETE FROM approvals WHERE entity_type = "registration_application" AND requested_by = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM audit_logs WHERE user_id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM security_logs WHERE user_id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
        }
    }
    foreach (glob($cookieDir . '/*') ?: [] as $f) {
        @unlink($f);
    }
    @rmdir($cookieDir);
}

echo PHP_EOL . "AUTH SUITE SUMMARY: {$passed} passed, {$failed} failed" . PHP_EOL;
exit($failed > 0 ? 1 : 0);

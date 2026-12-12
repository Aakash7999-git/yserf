<?php

declare(strict_types=1);

namespace Yserf\Services;

use PDO;
use RuntimeException;
use Yserf\Auth;
use Yserf\Core\App;
use Yserf\Core\SerialAllocator;
use Yserf\Security;

final class AuthWorkflowService
{
    public const ALLOWED_STATES = [
        'pending_verification',
        'pending_approval',
        'active',
        'rejected',
        'suspended',
        'locked',
    ];

    public const PRIVILEGED_ROLES = [
        'super_admin',
        'founder_trustee',
        'board_trustee',
        'department_head',
        'institution_head',
        'office_staff',
        'accounts',
        'admission_coordinator',
    ];

    public const REGISTRATION_ROLES = [
        'student' => [
            'label_en' => 'Student',
            'label_hi' => 'विद्यार्थी',
            'requires_approval' => true,
            'badge' => 'navy',
            'desc_en' => 'Enrolled or prospective learners accessing courses, attendance, results, and ID cards.',
            'desc_hi' => 'पाठ्यक्रम, उपस्थिति, परिणाम और परिचय पत्र के लिए विद्यार्थी पंजीकरण।',
        ],
        'faculty' => [
            'label_en' => 'Faculty / Trainer',
            'label_hi' => 'संकाय / प्रशिक्षक',
            'requires_approval' => true,
            'badge' => 'gold',
            'desc_en' => 'Educators, subject experts, and vocational trainers managing batches and assessments.',
            'desc_hi' => 'बैच, उपस्थिति और मूल्यांकन प्रबंधन हेतु संकाय एवं प्रशिक्षक खाता।',
        ],
        'researcher' => [
            'label_en' => 'Researcher / Author',
            'label_hi' => 'शोधकर्ता / लेखक',
            'requires_approval' => true,
            'badge' => 'navy',
            'desc_en' => 'Authors and scholars submitting manuscripts, peer reviews, and conference papers.',
            'desc_hi' => 'शोध पत्र, समीक्षा और सम्मेलन प्रस्तुति हेतु शोधकर्ता एवं लेखक खाता।',
        ],
        'volunteer' => [
            'label_en' => 'Volunteer / NGO Coordinator',
            'label_hi' => 'स्वयंसेवक / एनजीओ समन्वयक',
            'requires_approval' => true,
            'badge' => 'green',
            'desc_en' => 'Community volunteers contributing to literacy, healthcare, environment, and rural missions.',
            'desc_hi' => 'साक्षरता, स्वास्थ्य, पर्यावरण और ग्रामीण कल्याण कार्यों हेतु स्वयंसेवक पंजीकरण।',
        ],
        'donor' => [
            'label_en' => 'Donor / Patron',
            'label_hi' => 'दाता / संरक्षक',
            'requires_approval' => false,
            'badge' => 'saffron',
            'desc_en' => 'Supporters tracking charitable contributions, 80G tax receipts, and CSR campaigns.',
            'desc_hi' => 'दान, 80G रसीद और कल्याण अभियानों को ट्रैक करने हेतु दाता पोर्टल।',
        ],
        'public_user' => [
            'label_en' => 'Public User / Community Member',
            'label_hi' => 'सामान्य उपयोगकर्ता / सदस्य',
            'requires_approval' => false,
            'badge' => 'green',
            'desc_en' => 'Citizens accessing institutional catalogues, events, workshops, and certificate checks.',
            'desc_hi' => 'पाठ्यक्रम, कार्यक्रम और प्रमाणपत्र सत्यापन हेतु सामान्य नागरिक खाता।',
        ],
    ];

    public static function clientIp(): string
    {
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), 0, 45);
    }

    public static function authenticate(
        PDO $pdo,
        string $identifier,
        string $password,
        string $portalKey = 'general',
        bool $remember = false
    ): array {
        $cleanIdentifier = strtolower(Security::cleanText($identifier, 190));
        $ip = self::clientIp();

        if ($cleanIdentifier === '' || $password === '') {
            throw new RuntimeException('Please enter both your email/username and password.', 422);
        }

        // IP & identifier brute-force rate limit in last 15 minutes
        $rateStmt = $pdo->prepare(
            'SELECT
                SUM(CASE WHEN identifier = ? THEN 1 ELSE 0 END) AS id_failures,
                SUM(CASE WHEN ip_address = ? THEN 1 ELSE 0 END) AS ip_failures
             FROM login_attempts
             WHERE succeeded = 0
               AND attempted_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)
               AND (identifier = ? OR ip_address = ?)'
        );
        $rateStmt->execute([$cleanIdentifier, $ip, $cleanIdentifier, $ip]);
        $rate = $rateStmt->fetch() ?: ['id_failures' => 0, 'ip_failures' => 0];

        if ((int) ($rate['id_failures'] ?? 0) >= 8 || (int) ($rate['ip_failures'] ?? 0) >= 35) {
            AuditService::security($pdo, null, 'login_rate_limited', $portalKey, $cleanIdentifier, 'blocked', 'Too many failed attempts in 15 minutes');
            throw new RuntimeException('Too many login attempts detected. Please wait 15 minutes before trying again.', 429);
        }

        $stmt = $pdo->prepare(
            'SELECT u.id, u.role_id, u.name, u.username, u.email, u.password_hash, u.active,
                    u.status, u.status_reason, u.email_verified_at, u.department_id, u.institution_id,
                    u.preferred_lang, u.failed_login_attempts, u.locked_until,
                    (u.locked_until IS NOT NULL AND u.locked_until > NOW()) AS is_currently_locked
             FROM users u
             WHERE (LOWER(u.email) = ? OR LOWER(u.username) = ?)
             LIMIT 1'
        );
        $stmt->execute([$cleanIdentifier, $cleanIdentifier]);
        $user = $stmt->fetch();

        // Always execute constant-time verification check to avoid user enumeration
        $dummyHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $passwordValid = $user
            ? password_verify($password, (string) $user['password_hash'])
            : (password_verify($password, $dummyHash) && false);

        if (!$user || !$passwordValid) {
            self::recordAttempt($pdo, $cleanIdentifier, $ip, false);
            if ($user) {
                $attempts = (int) $user['failed_login_attempts'] + 1;
                if ($attempts >= 5) {
                    $pdo->prepare('UPDATE users SET failed_login_attempts = ?, locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?')
                        ->execute([$attempts, (int) $user['id']]);
                } else {
                    $pdo->prepare('UPDATE users SET failed_login_attempts = ?, locked_until = NULL WHERE id = ?')
                        ->execute([$attempts, (int) $user['id']]);
                }
            }
            AuditService::security($pdo, $user ? (int) $user['id'] : null, 'login_failed', $portalKey, $cleanIdentifier, 'failed', 'Invalid credentials');
            throw new RuntimeException('Invalid credentials. Please verify your email/username and password.', 401);
        }

        // Credentials matched! Now check lockouts and restricted account states without leaking before password check
        if (!empty($user['is_currently_locked'])) {
            $context = [
                'name' => (string) $user['name'],
                'email' => (string) $user['email'],
                'reason' => 'Repeated failed login attempts detected. Temporary security lock active until ' . $user['locked_until'] . '.',
                'until' => (string) $user['locked_until'],
            ];
            $_SESSION['auth_status_notice'] = array_merge(['state' => 'locked'], $context);
            AuditService::security($pdo, (int) $user['id'], 'login_blocked', $portalKey, (string) $user['email'], 'blocked', 'Account temporarily locked');
            throw new AuthStatusException('Account temporarily locked due to repeated failed attempts. Please wait 15 minutes or reset your password.', 'locked', $context, 423);
        }

        $status = strtolower((string) ($user['status'] ?? 'active'));
        if ($status !== 'active' || !(bool) $user['active']) {
            $effectiveState = match ($status) {
                'pending_verification' => 'pending_verification',
                'pending_approval' => 'pending_approval',
                'rejected' => 'rejected',
                'locked' => 'locked',
                default => 'suspended',
            };
            $context = [
                'name' => (string) $user['name'],
                'email' => (string) $user['email'],
                'reason' => (string) ($user['status_reason'] ?? ''),
            ];
            $_SESSION['auth_status_notice'] = array_merge(['state' => $effectiveState], $context);
            AuditService::security($pdo, (int) $user['id'], 'login_blocked', $portalKey, (string) $user['email'], 'blocked', "Status: {$effectiveState}");

            $msgMap = [
                'pending_verification' => 'Please verify your email address before signing in.',
                'pending_approval' => 'Your registration is pending administrative approval.',
                'rejected' => 'Your registration application was not approved.',
                'locked' => 'Your account has been locked by security policy.',
                'suspended' => 'Your account is currently suspended or deactivated. Contact IT Administration.',
            ];
            throw new AuthStatusException($msgMap[$effectiveState], $effectiveState, $context, $effectiveState === 'locked' ? 423 : 403);
        }

        self::recordAttempt($pdo, $cleanIdentifier, $ip, true);
        return Auth::login($pdo, $identifier, $password, $portalKey, $remember);
    }

    public static function register(PDO $pdo, array $input): array
    {
        $name = Security::cleanText((string) ($input['name'] ?? ''), 150);
        $email = strtolower(Security::cleanText((string) ($input['email'] ?? ''), 190));
        $phone = Security::cleanText((string) ($input['phone'] ?? ''), 25);
        $password = (string) ($input['password'] ?? '');
        $confirmPassword = (string) ($input['confirmPassword'] ?? '');
        $roleSlug = strtolower(Security::cleanText((string) ($input['roleSlug'] ?? 'public_user'), 60));
        $preferredLang = ($input['preferredLang'] ?? 'en') === 'hi' ? 'hi' : 'en';

        if (in_array($roleSlug, self::PRIVILEGED_ROLES, true)) {
            AuditService::security($pdo, null, 'registration_privileged_blocked', 'register', $email, 'blocked', "Attempted self-registration for privileged role: {$roleSlug}");
            throw new RuntimeException('Privileged institutional roles cannot be created via public self-registration. Contact Super Admin / IT Administration.', 403);
        }

        if (!isset(self::REGISTRATION_ROLES[$roleSlug])) {
            throw new RuntimeException('Please choose a valid registration category.', 422);
        }

        if ($name === '' || mb_strlen($name) < 2) {
            throw new RuntimeException('Full name is required (at least 2 characters).', 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Please provide a valid email address.', 422);
        }
        if ($phone === '' || mb_strlen(preg_replace('/\D+/', '', $phone)) < 8) {
            throw new RuntimeException('Please enter a valid mobile / contact number.', 422);
        }

        self::assertStrongPassword($password, $confirmPassword);

        if (empty($input['consentTerms']) || empty($input['consentPrivacy'])) {
            throw new RuntimeException('Please accept the YSERF Terms of Use and Privacy Policy to continue.', 422);
        }

        // Duplicate email check
        $dupStmt = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = ? LIMIT 1');
        $dupStmt->execute([$email]);
        if ($dupStmt->fetch()) {
            throw new RuntimeException('An account with this email address already exists. Please sign in or reset your password.', 409);
        }

        // Role-specific validations
        $departmentId = !empty($input['departmentId']) ? (int) $input['departmentId'] : null;
        $institutionId = !empty($input['institutionId']) ? (int) $input['institutionId'] : null;
        $courseId = !empty($input['courseId']) ? (int) $input['courseId'] : null;
        $admissionRef = Security::cleanText((string) ($input['admissionReference'] ?? ''), 60) ?: null;
        $qualification = Security::cleanText((string) ($input['qualification'] ?? ''), 190) ?: null;
        $affiliation = Security::cleanText((string) ($input['affiliation'] ?? ''), 190) ?: null;
        $researchInterests = Security::cleanMultiline((string) ($input['researchInterests'] ?? ''), 1000) ?: null;
        $skills = Security::cleanMultiline((string) ($input['skills'] ?? ''), 1000) ?: null;
        $availability = Security::cleanText((string) ($input['availability'] ?? ''), 190) ?: null;
        $donorType = Security::cleanText((string) ($input['donorType'] ?? ''), 60) ?: null;
        $panOptional = strtoupper(Security::cleanText((string) ($input['panOptional'] ?? ''), 20)) ?: null;

        if ($roleSlug === 'student' && $courseId === null) {
            throw new RuntimeException('Please select your course or programme for Student registration.', 422);
        }
        if ($roleSlug === 'faculty' && ($departmentId === null || $qualification === null)) {
            throw new RuntimeException('Department and highest qualification are required for Faculty registration.', 422);
        }
        if ($roleSlug === 'researcher' && $affiliation === null) {
            throw new RuntimeException('Institutional affiliation or independent scholar details are required for Researcher registration.', 422);
        }
        if ($roleSlug === 'volunteer' && ($skills === null || $availability === null)) {
            throw new RuntimeException('Areas of interest/skills and availability are required for Volunteer registration.', 422);
        }

        // Verify optional foreign keys exist so strict FKs never fail silently
        if ($departmentId !== null && !$pdo->query("SELECT id FROM departments WHERE id = {$departmentId}")->fetchColumn()) {
            $departmentId = null;
        }
        if ($institutionId !== null && !$pdo->query("SELECT id FROM institutions WHERE id = {$institutionId}")->fetchColumn()) {
            $institutionId = null;
        }
        if ($courseId !== null && !$pdo->query("SELECT id FROM courses WHERE id = {$courseId}")->fetchColumn()) {
            $courseId = null;
        }

        $roleStmt = $pdo->prepare('SELECT id FROM roles WHERE slug = ? LIMIT 1');
        $roleStmt->execute([$roleSlug]);
        $roleId = (int) $roleStmt->fetchColumn();
        if ($roleId <= 0) {
            throw new RuntimeException('Selected role configuration is unavailable.', 500);
        }

        $baseUsername = preg_replace('/[^a-z0-9_]/', '', explode('@', $email)[0]) ?: 'yserf_user';
        $username = substr($baseUsername, 0, 60) . '_' . random_int(100, 999);

        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        $pdo->beginTransaction();
        try {
            $userInsert = $pdo->prepare(
                'INSERT INTO users
                 (role_id, username, name, email, phone, department_id, institution_id, password_hash, active, status, preferred_lang)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, "pending_verification", ?)'
            );
            $userInsert->execute([
                $roleId,
                $username,
                $name,
                $email,
                $phone,
                $departmentId,
                $institutionId,
                password_hash($password, PASSWORD_DEFAULT),
                $preferredLang,
            ]);
            $userId = (int) $pdo->lastInsertId();

            $pdo->prepare(
                'INSERT INTO user_roles (user_id, role_id, department_id, institution_id, is_primary, active)
                 VALUES (?, ?, ?, ?, 1, 0)'
            )->execute([$userId, $roleId, $departmentId, $institutionId]);

            $appRef = SerialAllocator::next($pdo, 'YSERF-USR');
            $pdo->prepare(
                'INSERT INTO registration_applications
                 (application_ref, user_id, requested_role_slug, department_id, institution_id, course_id,
                  admission_reference, qualification, affiliation, research_interests, skills, availability,
                  donor_type, pan_optional, consent_terms, consent_privacy, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 1, "pending_verification")'
            )->execute([
                $appRef,
                $userId,
                $roleSlug,
                $departmentId,
                $institutionId,
                $courseId,
                $admissionRef,
                $qualification,
                $affiliation,
                $researchInterests,
                $skills,
                $availability,
                $donorType,
                $panOptional,
            ]);

            $pdo->prepare(
                'INSERT INTO email_verification_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR))'
            )->execute([$userId, $tokenHash]);

            AuditService::security($pdo, $userId, 'registration_submitted', $roleSlug, $email, 'info', "Application {$appRef} awaiting email verification");
            AuditService::log($pdo, $userId, 'user.register', 'registration_application', $userId, null, ['role' => $roleSlug, 'ref' => $appRef], 'Self-registration created');

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        $verifyUrl = self::absoluteAppUrl('verify-email.php?token=' . urlencode($rawToken));
        self::dispatchNotificationEmail(
            $email,
            'Verify your YSERF Portal Email Address',
            "Dear {$name},\n\nThank you for registering with YSERF (Application Reference: {$appRef}).\nPlease verify your email address within 24 hours by opening this link:\n{$verifyUrl}\n\nRegards,\nYSERF Administration"
        );

        return [
            'user_id' => $userId,
            'application_ref' => $appRef,
            'email' => $email,
            'role_slug' => $roleSlug,
            'requires_approval' => self::REGISTRATION_ROLES[$roleSlug]['requires_approval'],
        ];
    }

    public static function verifyEmailToken(PDO $pdo, string $rawToken): array
    {
        $cleanToken = trim($rawToken);
        if (!preg_match('/^[a-f0-9]{64}$/', $cleanToken)) {
            throw new RuntimeException('Invalid email verification link.', 422);
        }

        $hash = hash('sha256', $cleanToken);
        $stmt = $pdo->prepare(
            'SELECT t.id AS token_id, t.user_id, t.expires_at, t.used_at,
                    (t.expires_at < NOW()) AS is_expired,
                    u.name, u.email, u.status, u.role_id, u.department_id, u.institution_id,
                    r.slug AS role_slug, ra.id AS application_id, ra.application_ref
             FROM email_verification_tokens t
             JOIN users u ON u.id = t.user_id
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN registration_applications ra ON ra.user_id = u.id
             WHERE t.token_hash = ?
             LIMIT 1'
        );
        $stmt->execute([$hash]);
        $row = $stmt->fetch();

        if (!$row) {
            throw new RuntimeException('This verification link was not found or is no longer valid.', 404);
        }
        if ($row['used_at'] !== null) {
            throw new RuntimeException('This verification link has already been used.', 409);
        }
        if (!empty($row['is_expired'])) {
            throw new RuntimeException('This verification link has expired. Please request a fresh verification email.', 410);
        }

        $roleMeta = self::REGISTRATION_ROLES[$row['role_slug']] ?? ['requires_approval' => true];
        $requiresApproval = !empty($roleMeta['requires_approval']);

        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE email_verification_tokens SET used_at = NOW() WHERE id = ?')
                ->execute([(int) $row['token_id']]);

            if ($requiresApproval) {
                $pdo->prepare(
                    'UPDATE users SET active = 0, status = "pending_approval", email_verified_at = NOW() WHERE id = ?'
                )->execute([(int) $row['user_id']]);

                if (!empty($row['application_id'])) {
                    $pdo->prepare(
                        'UPDATE registration_applications SET status = "pending_approval" WHERE id = ?'
                    )->execute([(int) $row['application_id']]);

                    // Add to maker-checker approvals queue if not already queued
                    $chk = $pdo->prepare('SELECT id FROM approvals WHERE entity_type = "registration_application" AND entity_id = ? LIMIT 1');
                    $chk->execute([(int) $row['application_id']]);
                    if (!$chk->fetchColumn()) {
                        $pdo->prepare(
                            'INSERT INTO approvals (module, entity_type, entity_id, title, requested_by, assigned_role, department_id, status)
                             VALUES ("admin", "registration_application", ?, ?, ?, "super_admin", ?, "pending")'
                        )->execute([
                            (int) $row['application_id'],
                            'Account Approval: ' . $row['name'] . ' (' . strtoupper((string) $row['role_slug']) . ')',
                            (int) $row['user_id'],
                            $row['department_id'] ? (int) $row['department_id'] : null,
                        ]);
                    }
                }

                AuditService::security($pdo, (int) $row['user_id'], 'email_verified', (string) $row['role_slug'], (string) $row['email'], 'info', 'Email verified; awaiting admin approval');
                $finalState = 'pending_approval';
            } else {
                $pdo->prepare(
                    'UPDATE users SET active = 1, status = "active", email_verified_at = NOW() WHERE id = ?'
                )->execute([(int) $row['user_id']]);

                $pdo->prepare('UPDATE user_roles SET active = 1, approved_at = NOW() WHERE user_id = ? AND role_id = ?')
                    ->execute([(int) $row['user_id'], (int) $row['role_id']]);

                if (!empty($row['application_id'])) {
                    $pdo->prepare(
                        'UPDATE registration_applications SET status = "approved", reviewed_at = NOW(), review_notes = "Auto-activated upon email verification" WHERE id = ?'
                    )->execute([(int) $row['application_id']]);
                }

                AuditService::security($pdo, (int) $row['user_id'], 'email_verified', (string) $row['role_slug'], (string) $row['email'], 'success', 'Email verified; account activated');
                $finalState = 'active';
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return [
            'state' => $finalState,
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
            'role_slug' => (string) $row['role_slug'],
            'application_ref' => (string) ($row['application_ref'] ?? ''),
        ];
    }

    public static function resendVerification(PDO $pdo, string $email): void
    {
        $cleanEmail = strtolower(Security::cleanText($email, 190));
        if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $stmt = $pdo->prepare('SELECT id, name, email, status FROM users WHERE LOWER(email) = ? LIMIT 1');
        $stmt->execute([$cleanEmail]);
        $user = $stmt->fetch();

        if (!$user || $user['status'] !== 'pending_verification') {
            return;
        }

        $pdo->prepare('UPDATE email_verification_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL')
            ->execute([(int) $user['id']]);

        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        $pdo->prepare('INSERT INTO email_verification_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR))')
            ->execute([(int) $user['id'], $tokenHash]);

        $verifyUrl = self::absoluteAppUrl('verify-email.php?token=' . urlencode($rawToken));
        self::dispatchNotificationEmail(
            (string) $user['email'],
            'YSERF Portal Email Verification Link',
            "Dear {$user['name']},\n\nPlease verify your YSERF account email address:\n{$verifyUrl}\n\nThis link expires in 24 hours."
        );

        AuditService::security($pdo, (int) $user['id'], 'verification_resent', 'verify', $cleanEmail, 'info', 'Fresh verification token sent');
    }

    public static function requestPasswordReset(PDO $pdo, string $email): void
    {
        $cleanEmail = strtolower(Security::cleanText($email, 190));
        if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Please enter a valid email address.', 422);
        }

        $stmt = $pdo->prepare('SELECT id, name, email, status FROM users WHERE LOWER(email) = ? LIMIT 1');
        $stmt->execute([$cleanEmail]);
        $user = $stmt->fetch();

        // Always succeed outwardly so account existence cannot be enumerated
        if (!$user || $user['status'] === 'rejected') {
            AuditService::security($pdo, null, 'password_reset_unknown', 'forgot-password', $cleanEmail, 'info', 'Reset requested for non-active/unknown email');
            return;
        }

        $pdo->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL')
            ->execute([(int) $user['id']]);

        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        $pdo->prepare(
            'INSERT INTO password_reset_tokens (user_id, token_hash, requested_ip, expires_at) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
        )->execute([(int) $user['id'], $tokenHash, self::clientIp()]);

        $resetUrl = self::absoluteAppUrl('reset-password.php?token=' . urlencode($rawToken));
        self::dispatchNotificationEmail(
            (string) $user['email'],
            'YSERF Portal Password Reset Request',
            "Dear {$user['name']},\n\nA password reset was requested for your YSERF account.\nOpen the single-use link below within 30 minutes to choose a new password:\n{$resetUrl}\n\nIf you did not request this, please ignore this message."
        );

        AuditService::security($pdo, (int) $user['id'], 'password_reset_requested', 'forgot-password', $cleanEmail, 'info', 'Single-use reset token generated');
    }

    public static function validateResetToken(PDO $pdo, string $rawToken): ?array
    {
        $cleanToken = trim($rawToken);
        if (!preg_match('/^[a-f0-9]{64}$/', $cleanToken)) {
            return null;
        }

        $hash = hash('sha256', $cleanToken);
        $stmt = $pdo->prepare(
            'SELECT t.id AS token_id, t.user_id, t.expires_at, t.used_at, u.name, u.email
             FROM password_reset_tokens t
             JOIN users u ON u.id = t.user_id
             WHERE t.token_hash = ? AND t.used_at IS NULL AND t.expires_at >= NOW()
             LIMIT 1'
        );
        $stmt->execute([$hash]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function resetPasswordWithToken(PDO $pdo, string $rawToken, string $newPassword, string $confirmPassword): void
    {
        $cleanToken = trim($rawToken);
        if (!preg_match('/^[a-f0-9]{64}$/', $cleanToken)) {
            throw new RuntimeException('Invalid password reset token.', 422);
        }

        self::assertStrongPassword($newPassword, $confirmPassword);
        $hash = hash('sha256', $cleanToken);

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'SELECT t.id AS token_id, t.user_id, u.name, u.email
                 FROM password_reset_tokens t
                 JOIN users u ON u.id = t.user_id
                 WHERE t.token_hash = ? AND t.used_at IS NULL AND t.expires_at >= NOW()
                 LIMIT 1 FOR UPDATE'
            );
            $stmt->execute([$hash]);
            $row = $stmt->fetch();

            if (!$row) {
                throw new RuntimeException('This password reset link is invalid or has expired.', 410);
            }

            $userId = (int) $row['user_id'];
            $pdo->prepare(
                'UPDATE users
                 SET password_hash = ?, password_changed_at = NOW(), failed_login_attempts = 0, locked_until = NULL
                 WHERE id = ?'
            )->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);

            $pdo->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL')
                ->execute([$userId]);

            AuditService::security($pdo, $userId, 'password_reset_completed', 'reset-password', (string) $row['email'], 'success', 'Password changed via single-use token');
            AuditService::log($pdo, $userId, 'user.password_reset', 'user', $userId, null, null, 'Password updated');

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        self::dispatchNotificationEmail(
            (string) $row['email'],
            'YSERF Portal Password Changed',
            "Dear {$row['name']},\n\nYour YSERF account password was successfully updated. If you did not authorise this change, please contact IT Administration immediately."
        );
    }

    public static function approveRegistration(
        PDO $pdo,
        int $reviewerId,
        int $applicationId,
        ?int $departmentId = null,
        ?int $institutionId = null,
        string $notes = ''
    ): void {
        $stmt = $pdo->prepare(
            'SELECT ra.*, u.role_id, u.email, u.name, r.id AS requested_role_id
             FROM registration_applications ra
             JOIN users u ON u.id = ra.user_id
             JOIN roles r ON r.slug = ra.requested_role_slug
             WHERE ra.id = ? LIMIT 1'
        );
        $stmt->execute([$applicationId]);
        $appRow = $stmt->fetch();
        if (!$appRow) {
            throw new RuntimeException('Registration application not found.', 404);
        }

        $finalDept = $departmentId ?: ($appRow['department_id'] ? (int) $appRow['department_id'] : null);
        $finalInst = $institutionId ?: ($appRow['institution_id'] ? (int) $appRow['institution_id'] : null);
        $userId = (int) $appRow['user_id'];
        $roleId = (int) $appRow['requested_role_id'];
        $cleanNotes = Security::cleanText($notes, 500) ?: 'Approved by administrator';

        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE registration_applications
                 SET status = "approved", department_id = ?, institution_id = ?, reviewed_by = ?, reviewed_at = NOW(), review_notes = ?
                 WHERE id = ?'
            )->execute([$finalDept, $finalInst, $reviewerId, $cleanNotes, $applicationId]);

            $pdo->prepare(
                'UPDATE users
                 SET active = 1, status = "active", status_reason = NULL,
                     department_id = ?, institution_id = ?, email_verified_at = COALESCE(email_verified_at, NOW())
                 WHERE id = ?'
            )->execute([$finalDept, $finalInst, $userId]);

            $urStmt = $pdo->prepare('SELECT id FROM user_roles WHERE user_id = ? AND role_id = ? LIMIT 1');
            $urStmt->execute([$userId, $roleId]);
            if ($urStmt->fetchColumn()) {
                $pdo->prepare(
                    'UPDATE user_roles
                     SET active = 1, department_id = ?, institution_id = ?, approved_by = ?, approved_at = NOW()
                     WHERE user_id = ? AND role_id = ?'
                )->execute([$finalDept, $finalInst, $reviewerId, $userId, $roleId]);
            } else {
                $pdo->prepare(
                    'INSERT INTO user_roles (user_id, role_id, department_id, institution_id, is_primary, approved_by, approved_at, active)
                     VALUES (?, ?, ?, ?, 1, ?, NOW(), 1)'
                )->execute([$userId, $roleId, $finalDept, $finalInst, $reviewerId]);
            }

            $pdo->prepare(
                'UPDATE approvals SET status = "approved", decision_by = ?, decision_notes = ?, decided_at = NOW()
                 WHERE entity_type = "registration_application" AND entity_id = ? AND status = "pending"'
            )->execute([$reviewerId, $cleanNotes, $applicationId]);

            AuditService::log($pdo, $reviewerId, 'registration.approve', 'registration_application', $applicationId, ['status' => $appRow['status']], ['status' => 'approved'], $cleanNotes);
            AuditService::security($pdo, $userId, 'account_approved', (string) $appRow['requested_role_slug'], (string) $appRow['email'], 'success', "Approved by admin #{$reviewerId}");

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        self::dispatchNotificationEmail(
            (string) $appRow['email'],
            'YSERF Account Approved',
            "Dear {$appRow['name']},\n\nYour YSERF account ({$appRow['application_ref']}) has been approved. You may now sign in at: " . self::absoluteAppUrl('login.php')
        );
    }

    public static function rejectRegistration(PDO $pdo, int $reviewerId, int $applicationId, string $reason): void
    {
        $cleanReason = Security::cleanText($reason, 500) ?: 'Application did not meet institutional verification requirements.';
        $stmt = $pdo->prepare('SELECT id, user_id, application_ref, requested_role_slug FROM registration_applications WHERE id = ? LIMIT 1');
        $stmt->execute([$applicationId]);
        $appRow = $stmt->fetch();
        if (!$appRow) {
            throw new RuntimeException('Registration application not found.', 404);
        }

        $userId = (int) $appRow['user_id'];
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE registration_applications
                 SET status = "rejected", reviewed_by = ?, reviewed_at = NOW(), review_notes = ?
                 WHERE id = ?'
            )->execute([$reviewerId, $cleanReason, $applicationId]);

            $pdo->prepare(
                'UPDATE users SET active = 0, status = "rejected", status_reason = ? WHERE id = ?'
            )->execute([substr($cleanReason, 0, 255), $userId]);

            $pdo->prepare('UPDATE user_roles SET active = 0 WHERE user_id = ?')->execute([$userId]);

            $pdo->prepare(
                'UPDATE approvals SET status = "rejected", decision_by = ?, decision_notes = ?, decided_at = NOW()
                 WHERE entity_type = "registration_application" AND entity_id = ? AND status = "pending"'
            )->execute([$reviewerId, $cleanReason, $applicationId]);

            AuditService::log($pdo, $reviewerId, 'registration.reject', 'registration_application', $applicationId, null, ['status' => 'rejected'], $cleanReason);
            AuditService::security($pdo, $userId, 'account_rejected', (string) $appRow['requested_role_slug'], null, 'blocked', $cleanReason);

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function updateUserStatus(PDO $pdo, int $adminId, int $targetUserId, string $newStatus, string $reason = ''): void
    {
        if (!in_array($newStatus, self::ALLOWED_STATES, true)) {
            throw new RuntimeException('Invalid account status value.', 422);
        }
        if ($targetUserId === $adminId && $newStatus !== 'active') {
            throw new RuntimeException('You cannot suspend or deactivate your own active administrator account.', 422);
        }

        $isActive = $newStatus === 'active' ? 1 : 0;
        $cleanReason = Security::cleanText($reason, 255) ?: null;

        if ($newStatus === 'active') {
            $pdo->prepare(
                'UPDATE users
                 SET active = 1, status = "active", status_reason = NULL,
                     failed_login_attempts = 0, locked_until = NULL,
                     email_verified_at = COALESCE(email_verified_at, NOW())
                 WHERE id = ?'
            )->execute([$targetUserId]);
            $pdo->prepare('UPDATE user_roles SET active = 1, approved_by = COALESCE(approved_by, ?), approved_at = COALESCE(approved_at, NOW()) WHERE user_id = ?')
                ->execute([$adminId, $targetUserId]);
        } else {
            $pdo->prepare(
                'UPDATE users SET active = ?, status = ?, status_reason = ? WHERE id = ?'
            )->execute([$isActive, $newStatus, $cleanReason, $targetUserId]);
        }

        AuditService::log($pdo, $adminId, 'user.status_change', 'user', $targetUserId, null, ['status' => $newStatus], $cleanReason ?? 'Status changed by administrator');
        AuditService::security($pdo, $targetUserId, 'account_status_' . $newStatus, 'admin', null, $newStatus === 'active' ? 'success' : 'blocked', $cleanReason ?? "Status changed to {$newStatus}");
    }

    public static function syncUserRoles(
        PDO $pdo,
        int $adminId,
        int $targetUserId,
        array $roleIds,
        int $primaryRoleId,
        ?int $departmentId,
        ?int $institutionId
    ): void {
        $roleIds = array_values(array_unique(array_filter(array_map('intval', $roleIds), static fn (int $r): bool => $r > 0)));
        if (empty($roleIds)) {
            throw new RuntimeException('At least one role must remain assigned to the user.', 422);
        }
        if (!in_array($primaryRoleId, $roleIds, true)) {
            $primaryRoleId = $roleIds[0];
        }

        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE users SET role_id = ?, department_id = ?, institution_id = ? WHERE id = ?')
                ->execute([$primaryRoleId, $departmentId, $institutionId, $targetUserId]);

            $pdo->prepare('UPDATE user_roles SET active = 0, is_primary = 0 WHERE user_id = ?')->execute([$targetUserId]);

            foreach ($roleIds as $rId) {
                $isPrim = $rId === $primaryRoleId ? 1 : 0;
                $chk = $pdo->prepare('SELECT id FROM user_roles WHERE user_id = ? AND role_id = ? LIMIT 1');
                $chk->execute([$targetUserId, $rId]);
                if ($chk->fetchColumn()) {
                    $pdo->prepare(
                        'UPDATE user_roles
                         SET active = 1, is_primary = ?, department_id = ?, institution_id = ?, approved_by = ?, approved_at = NOW()
                         WHERE user_id = ? AND role_id = ?'
                    )->execute([$isPrim, $departmentId, $institutionId, $adminId, $targetUserId, $rId]);
                } else {
                    $pdo->prepare(
                        'INSERT INTO user_roles (user_id, role_id, department_id, institution_id, is_primary, approved_by, approved_at, active)
                         VALUES (?, ?, ?, ?, ?, ?, NOW(), 1)'
                    )->execute([$targetUserId, $rId, $departmentId, $institutionId, $isPrim, $adminId]);
                }
            }

            AuditService::log($pdo, $adminId, 'user.roles_updated', 'user', $targetUserId, null, ['roles' => $roleIds, 'primary' => $primaryRoleId], 'Roles updated by administrator');
            AuditService::security($pdo, $targetUserId, 'roles_updated', 'admin', null, 'info', 'Assigned roles updated by admin #' . $adminId);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private static function assertStrongPassword(string $password, string $confirm): void
    {
        if (mb_strlen($password) < 8) {
            throw new RuntimeException('Password must be at least 8 characters long.', 422);
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            throw new RuntimeException('Password must include at least one letter and one number.', 422);
        }
        if ($password !== $confirm) {
            throw new RuntimeException('Password and confirmation password do not match.', 422);
        }
    }

    private static function recordAttempt(PDO $pdo, string $identifier, string $ip, bool $succeeded): void
    {
        $pdo->prepare('INSERT INTO login_attempts (identifier, ip_address, succeeded) VALUES (?, ?, ?)')
            ->execute([substr($identifier, 0, 190), substr($ip, 0, 45), $succeeded ? 1 : 0]);
    }

    public static function absoluteAppUrl(string $path): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $rel = App::get()->url($path);
        return str_starts_with($rel, 'http') ? $rel : "{$scheme}://{$host}{$rel}";
    }

    public static function dispatchNotificationEmail(string $to, string $subject, string $body): void
    {
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        $entry = json_encode([
            'timestamp' => date('c'),
            'to' => $to,
            'subject' => $subject,
            'body' => $body,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        @file_put_contents($logDir . '/mail_preview.log', $entry . PHP_EOL, FILE_APPEND);

        if ((string) ($_ENV['MAIL_ENABLED'] ?? 'false') === 'true') {
            $from = (string) ($_ENV['MAIL_FROM'] ?? 'noreply@yserf.org');
            @mail($to, $subject, $body, "From: YSERF Portal <{$from}>\r\nContent-Type: text/plain; charset=UTF-8");
        }
    }
}

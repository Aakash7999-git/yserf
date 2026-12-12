<?php

declare(strict_types=1);

namespace Yserf;

use PDO;
use RuntimeException;
use Yserf\Services\AuditService;

final class Auth
{
    public const SESSION_IDLE_TIMEOUT = 3600; // 60 minutes

    public static function login(PDO $pdo, string $identifier, string $password, string $portalKey = 'general', bool $remember = false): array
    {
        Security::startSession();

        $cleanIdentifier = strtolower(trim($identifier));
        $stmt = $pdo->prepare(
            'SELECT u.id, u.role_id, u.name, u.username, u.email, u.password_hash, u.active,
                    u.status, u.department_id, u.institution_id, u.preferred_lang,
                    u.failed_login_attempts, u.locked_until, u.must_change_password
             FROM users u
             WHERE (LOWER(u.email) = ? OR LOWER(u.username) = ?)
             LIMIT 1'
        );
        $stmt->execute([$cleanIdentifier, $cleanIdentifier]);
        $user = $stmt->fetch();

        if (!$user) {
            AuditService::security($pdo, null, 'login_failed', $portalKey, $cleanIdentifier, 'failed', 'Unknown account');
            throw new RuntimeException('Invalid credentials. Please verify your email/username and password.', 401);
        }

        if (!(bool) $user['active'] || ($user['status'] ?? 'active') !== 'active') {
            AuditService::security($pdo, (int) $user['id'], 'login_blocked', $portalKey, (string) $user['email'], 'blocked', 'Account suspended or deactivated');
            throw new RuntimeException('Your account is currently suspended or deactivated. Contact IT Administration.', 403);
        }

        if (!empty($user['locked_until']) && strtotime((string) $user['locked_until']) > time()) {
            AuditService::security($pdo, (int) $user['id'], 'login_locked', $portalKey, (string) $user['email'], 'blocked', 'Account temporarily locked due to failed attempts');
            throw new RuntimeException('This account is temporarily locked after repeated failed attempts. Try again later.', 423);
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            $attempts = (int) ($user['failed_login_attempts'] ?? 0) + 1;
            $lockedUntil = $attempts >= 5 ? date('Y-m-d H:i:s', time() + 900) : null;
            $pdo->prepare(
                'UPDATE users SET failed_login_attempts = ?, locked_until = ? WHERE id = ?'
            )->execute([$attempts, $lockedUntil, (int) $user['id']]);

            AuditService::security($pdo, (int) $user['id'], 'login_failed', $portalKey, (string) $user['email'], 'failed', "Bad password (attempt {$attempts})");
            throw new RuntimeException('Invalid credentials. Please verify your email/username and password.', 401);
        }

        $roles = self::fetchUserRoles($pdo, (int) $user['id'], (int) $user['role_id']);
        if (empty($roles)) {
            AuditService::security($pdo, (int) $user['id'], 'login_no_role', $portalKey, (string) $user['email'], 'blocked', 'No active roles assigned');
            throw new RuntimeException('No active roles are assigned to this account. Contact Super Admin.', 403);
        }

        $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), 0, 45);
        $pdo->prepare(
            'UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login_at = NOW(), last_login_ip = ? WHERE id = ?'
        )->execute([$ip, (int) $user['id']]);

        session_regenerate_id(true);
        if ($remember) {
            $params = session_get_cookie_params();
            setcookie(session_name(), session_id(), [
                'expires' => time() + 86400 * 7,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => (bool) $params['secure'],
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        // Select matching role if user logged in from a specific portal AND actually owns that role; otherwise primary
        $activeRole = $roles[0];
        if ($portalKey !== 'general') {
            foreach ($roles as $candidate) {
                if (($candidate['portal_key'] ?? '') === $portalKey || ($candidate['slug'] ?? '') === $portalKey) {
                    $activeRole = $candidate;
                    break;
                }
            }
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'role_id' => (int) $activeRole['role_id'],
            'role_slug' => (string) $activeRole['slug'],
            'role_name' => (string) $activeRole['display_name_en'],
            'role_name_hi' => (string) ($activeRole['display_name_hi'] ?? $activeRole['display_name_en']),
            'portal_key' => (string) ($activeRole['portal_key'] ?? $activeRole['slug']),
            'department_id' => $activeRole['department_id'] !== null ? (int) $activeRole['department_id'] : ($user['department_id'] !== null ? (int) $user['department_id'] : null),
            'institution_id' => $activeRole['institution_id'] !== null ? (int) $activeRole['institution_id'] : ($user['institution_id'] !== null ? (int) $user['institution_id'] : null),
            'name' => (string) $user['name'],
            'username' => (string) ($user['username'] ?? ''),
            'email' => (string) $user['email'],
            'needs_role_selection' => count($roles) > 1,
            'must_change_password' => !empty($user['must_change_password']),
            'last_activity' => time(),
        ];
        $_SESSION['user_roles'] = $roles;
        if (!empty($user['preferred_lang']) && in_array($user['preferred_lang'], ['en', 'hi'], true)) {
            $_SESSION['yserf_lang'] = $user['preferred_lang'];
        }

        AuditService::security($pdo, (int) $user['id'], 'login_success', $portalKey, (string) $user['email'], 'success', 'Role: ' . $activeRole['slug']);

        return $_SESSION['user'];
    }

    public static function fetchUserRoles(PDO $pdo, int $userId, int $fallbackRoleId): array
    {
        $stmt = $pdo->prepare(
            'SELECT ur.id AS assignment_id, ur.role_id, ur.department_id, ur.institution_id, ur.is_primary,
                    r.slug, r.name, COALESCE(r.display_name_en, r.name) AS display_name_en,
                    COALESCE(r.display_name_hi, r.display_name_en, r.name) AS display_name_hi,
                    r.portal_key, r.dashboard_route,
                    d.name_en AS department_name, i.name_en AS institution_name
             FROM user_roles ur
             INNER JOIN roles r ON r.id = ur.role_id
             LEFT JOIN departments d ON d.id = ur.department_id
             LEFT JOIN institutions i ON i.id = ur.institution_id
             WHERE ur.user_id = ? AND ur.active = 1 AND r.active = 1
             ORDER BY ur.is_primary DESC, r.sort_order ASC'
        );
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();

        if (!empty($rows)) {
            return $rows;
        }

        $fallbackStmt = $pdo->prepare(
            'SELECT 0 AS assignment_id, r.id AS role_id, u.department_id, u.institution_id, 1 AS is_primary,
                    r.slug, r.name, COALESCE(r.display_name_en, r.name) AS display_name_en,
                    COALESCE(r.display_name_hi, r.display_name_en, r.name) AS display_name_hi,
                    r.portal_key, r.dashboard_route,
                    d.name_en AS department_name, i.name_en AS institution_name
             FROM roles r
             INNER JOIN users u ON u.id = ?
             LEFT JOIN departments d ON d.id = u.department_id
             LEFT JOIN institutions i ON i.id = u.institution_id
             WHERE r.id = ? AND r.active = 1
             LIMIT 1'
        );
        $fallbackStmt->execute([$userId, $fallbackRoleId]);
        $row = $fallbackStmt->fetch();
        return $row ? [$row] : [];
    }

    public static function switchWorkspace(PDO $pdo, int $roleId, ?int $departmentId = null, ?int $institutionId = null): array
    {
        $current = self::user();
        if ($current === null) {
            throw new RuntimeException('Authentication required.', 401);
        }

        $roles = self::fetchUserRoles($pdo, (int) $current['id'], (int) $current['role_id']);
        $matched = null;
        foreach ($roles as $role) {
            if ((int) $role['role_id'] !== $roleId) {
                continue;
            }
            if ($departmentId !== null && (int) ($role['department_id'] ?? 0) !== $departmentId) {
                continue;
            }
            if ($institutionId !== null && (int) ($role['institution_id'] ?? 0) !== $institutionId) {
                continue;
            }
            $matched = $role;
            break;
        }

        if ($matched === null) {
            AuditService::security($pdo, (int) $current['id'], 'workspace_switch_denied', (string) $current['portal_key'], (string) $current['email'], 'blocked', "Attempted unapproved role_id={$roleId}");
            throw new RuntimeException('You are not authorised for the requested role or workspace.', 403);
        }

        session_regenerate_id(true);
        $_SESSION['user']['role_id'] = (int) $matched['role_id'];
        $_SESSION['user']['role_slug'] = (string) $matched['slug'];
        $_SESSION['user']['role_name'] = (string) $matched['display_name_en'];
        $_SESSION['user']['role_name_hi'] = (string) $matched['display_name_hi'];
        $_SESSION['user']['portal_key'] = (string) ($matched['portal_key'] ?? $matched['slug']);
        $_SESSION['user']['department_id'] = $matched['department_id'] !== null ? (int) $matched['department_id'] : null;
        $_SESSION['user']['institution_id'] = $matched['institution_id'] !== null ? (int) $matched['institution_id'] : null;
        $_SESSION['user']['needs_role_selection'] = false;
        $_SESSION['user']['last_activity'] = time();
        $_SESSION['user_roles'] = $roles;

        AuditService::log($pdo, (int) $current['id'], 'workspace.switch', 'user', (int) $current['id'], null, ['role_slug' => $matched['slug']], 'Workspace switched');

        return $_SESSION['user'];
    }

    public static function availableRoles(): array
    {
        Security::startSession();
        return is_array($_SESSION['user_roles'] ?? null) ? $_SESSION['user_roles'] : [];
    }

    public static function logout(?PDO $pdo = null): void
    {
        Security::startSession();
        if ($pdo instanceof PDO && !empty($_SESSION['user']['id'])) {
            AuditService::security($pdo, (int) $_SESSION['user']['id'], 'logout', (string) ($_SESSION['user']['portal_key'] ?? ''), (string) ($_SESSION['user']['email'] ?? ''), 'info', 'User signed out');
        }
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public static function user(): ?array
    {
        Security::startSession();
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user)) {
            return null;
        }

        $last = (int) ($user['last_activity'] ?? 0);
        if ($last > 0 && (time() - $last) > self::SESSION_IDLE_TIMEOUT) {
            self::logout();
            return null;
        }

        $_SESSION['user']['last_activity'] = time();
        return $_SESSION['user'];
    }
}

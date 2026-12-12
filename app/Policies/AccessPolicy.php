<?php

declare(strict_types=1);

namespace Yserf\Policies;

use PDO;
use Yserf\Permissions;

final class AccessPolicy
{
    private const GLOBAL_ADMIN_ROLES = [
        'super_admin',
        'founder_trustee',
        'board_trustee',
        'office_staff',
        'accounts',
        'admission_coordinator',
    ];

    public static function isGlobalRole(array $user): bool
    {
        return in_array((string) ($user['role_slug'] ?? ''), self::GLOBAL_ADMIN_ROLES, true);
    }

    public static function requirePermission(PDO $pdo, array $user, string $permission): void
    {
        if (!Permissions::can($pdo, (int) $user['role_id'], $permission)) {
            throw new \RuntimeException('Access denied: insufficient permissions for this action.', 403);
        }
    }

    public static function canAccessDepartment(array $user, ?int $departmentId): bool
    {
        if ($departmentId === null || self::isGlobalRole($user)) {
            return true;
        }
        $slug = (string) ($user['role_slug'] ?? '');
        if ($slug === 'department_head') {
            return !empty($user['department_id']) && (int) $user['department_id'] === $departmentId;
        }
        if ($slug === 'institution_head') {
            return empty($user['department_id']) || (int) $user['department_id'] === $departmentId;
        }
        return empty($user['department_id']) || (int) $user['department_id'] === $departmentId;
    }

    public static function canAccessInstitution(array $user, ?int $institutionId): bool
    {
        if ($institutionId === null || self::isGlobalRole($user)) {
            return true;
        }
        if (($user['role_slug'] ?? '') === 'institution_head') {
            return !empty($user['institution_id']) && (int) $user['institution_id'] === $institutionId;
        }
        return empty($user['institution_id']) || (int) $user['institution_id'] === $institutionId;
    }

    public static function canAccessOwnRecord(array $user, ?int $ownerUserId, ?string $ownerEmail = null): bool
    {
        $privileged = array_merge(self::GLOBAL_ADMIN_ROLES, ['department_head', 'institution_head']);
        if (in_array((string) ($user['role_slug'] ?? ''), $privileged, true)) {
            return true;
        }
        if ($ownerUserId !== null && (int) $user['id'] === $ownerUserId) {
            return true;
        }
        if ($ownerEmail !== null && $ownerEmail !== '' && strcasecmp((string) ($user['email'] ?? ''), $ownerEmail) === 0) {
            return true;
        }
        return false;
    }

    public static function canAccessStudentRecord(PDO $pdo, array $user, int $studentId): bool
    {
        if (self::isGlobalRole($user)) {
            return true;
        }
        $stmt = $pdo->prepare('SELECT user_id, email, department_id FROM students WHERE id = ? LIMIT 1');
        $stmt->execute([$studentId]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        $slug = (string) ($user['role_slug'] ?? '');
        if ($slug === 'department_head' || $slug === 'faculty') {
            return self::canAccessDepartment($user, $row['department_id'] !== null ? (int) $row['department_id'] : null);
        }
        if ($slug === 'student') {
            return self::canAccessOwnRecord($user, $row['user_id'] !== null ? (int) $row['user_id'] : null, (string) ($row['email'] ?? ''));
        }
        return false;
    }

    public static function canAccessVolunteerRecord(PDO $pdo, array $user, int $volunteerId): bool
    {
        if (self::isGlobalRole($user)) {
            return true;
        }
        $stmt = $pdo->prepare('SELECT user_id, email FROM volunteers WHERE id = ? LIMIT 1');
        $stmt->execute([$volunteerId]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        return self::canAccessOwnRecord($user, $row['user_id'] !== null ? (int) $row['user_id'] : null, (string) ($row['email'] ?? ''));
    }

    public static function canAccessResearchSubmission(PDO $pdo, array $user, int $submissionId): bool
    {
        if (self::isGlobalRole($user)) {
            return true;
        }
        $stmt = $pdo->prepare('SELECT user_id, author_email, department_id FROM research_submissions WHERE id = ? LIMIT 1');
        $stmt->execute([$submissionId]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        if (($user['role_slug'] ?? '') === 'department_head') {
            return self::canAccessDepartment($user, $row['department_id'] !== null ? (int) $row['department_id'] : null);
        }
        return self::canAccessOwnRecord($user, $row['user_id'] !== null ? (int) $row['user_id'] : null, (string) ($row['author_email'] ?? ''));
    }

    public static function canAccessDonationRecord(PDO $pdo, array $user, int $donationId): bool
    {
        if (self::isGlobalRole($user)) {
            return true;
        }
        $stmt = $pdo->prepare('SELECT donor_user_id, donor_email FROM donations WHERE id = ? LIMIT 1');
        $stmt->execute([$donationId]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        return self::canAccessOwnRecord($user, $row['donor_user_id'] !== null ? (int) $row['donor_user_id'] : null, (string) ($row['donor_email'] ?? ''));
    }

    public static function departmentFilter(array $user, string $column = 'department_id'): array
    {
        if (self::isGlobalRole($user) || empty($user['department_id'])) {
            return ['sql' => '', 'params' => []];
        }
        return ['sql' => " AND {$column} = ?", 'params' => [(int) $user['department_id']]];
    }
}

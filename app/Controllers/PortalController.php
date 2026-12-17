<?php

declare(strict_types=1);

namespace Yserf\Controllers;

use PDO;
use Yserf\Auth;
use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Core\SerialAllocator;
use Yserf\Core\Translator;
use Yserf\Core\View;
use Yserf\Middleware\AuthMiddleware;
use Yserf\Permissions;
use Yserf\Repositories\CmsRepository;
use Yserf\Security;
use Yserf\Services\AuditService;
use Yserf\Services\AuthWorkflowService;
use Yserf\Services\CmsWorkflowService;
use Yserf\Services\DashboardService;
use Yserf\Services\MediaService;
use Yserf\Services\PricingService;
use Yserf\Services\SidebarService;

final class PortalController
{
    public function handle(Request $request): never
    {
        $app = App::get();
        $pdo = $app->pdo();
        $user = AuthMiddleware::requireUser($request);

        if (!empty($user['needs_role_selection'])) {
            Response::redirect($app->url('workspace.php'));
        }
        if (($user['role_slug'] ?? '') === 'public_user') {
            Response::redirect($app->url('index.php'));
        }

        $module = preg_replace('/[^a-z0-9_-]/', '', strtolower((string) $request->query('module', 'dashboard'))) ?: 'dashboard';
        $section = preg_replace('/[^a-z0-9_-]/', '', strtolower((string) $request->query('section', 'home'))) ?: 'home';

        $sidebarGroups = SidebarService::forUser($pdo, $user);

        // Handle POST operations inside authenticated modules
        $flash = $_SESSION['portal_flash'] ?? null;
        unset($_SESSION['portal_flash']);

        if ($request->method() === 'POST') {
            if (!Security::verifyCsrfToken((string) $request->input('csrfToken', ''))) {
                $_SESSION['portal_flash'] = ['type' => 'danger', 'text' => 'Security token expired. Please try again.'];
                Response::redirect($app->url("portal.php?module={$module}&section={$section}"));
            }
            $flash = $this->handlePostAction($pdo, $user, $request);
            $_SESSION['portal_flash'] = $flash;
            Response::redirect($app->url("portal.php?module={$module}&section={$section}"));
        }

        // Verify server-side access for requested module/section
        $requiredPerm = $this->resolveRequiredPermission($module, $section, $sidebarGroups);
        if ($requiredPerm !== null && !Permissions::can($pdo, (int) $user['role_id'], $requiredPerm)) {
            $html = View::render('portal/forbidden', [
                'requiredPerm' => $requiredPerm,
                'user' => $user,
            ], 'portal');
            Response::html($html, 403);
        }

        if ($module === 'dashboard') {
            $dashboard = DashboardService::build($pdo, $user);
            $html = View::render('portal/dashboard', [
                'pageTitle' => 'Dashboard — YSERF Portal',
                'headerTitle' => Translator::isHindi() ? 'डैशबोर्ड' : 'Role Workspace Dashboard',
                'activeModule' => 'dashboard',
                'activeSection' => 'home',
                'sidebarGroups' => $sidebarGroups,
                'user' => $user,
                'dashboard' => $dashboard,
                'flash' => $flash,
            ], 'portal');
            Response::html($html);
        }

        $moduleData = $this->loadModuleData($pdo, $user, $module, $section);
        $template = ($module === 'cms') ? 'portal/cms' : (($module === 'pricing') ? 'portal/pricing' : 'portal/module');
        $html = View::render($template, [
            'pageTitle' => ucfirst($module) . ' — YSERF Portal',
            'headerTitle' => $moduleData['title'],
            'activeModule' => $module,
            'activeSection' => $section,
            'sidebarGroups' => $sidebarGroups,
            'user' => $user,
            'moduleData' => $moduleData,
            'csrfToken' => Security::csrfToken(),
            'flash' => $flash,
        ], 'portal');
        Response::html($html);
    }

    private function resolveRequiredPermission(string $module, string $section, array $sidebarGroups): ?string
    {
        if ($module === 'dashboard') {
            return 'dashboard.view';
        }
        foreach (SidebarService::groups() as $g) {
            foreach ($g['items'] as $it) {
                if ($it['module'] === $module && $it['section'] === $section) {
                    return $it['perm'];
                }
            }
        }
        foreach (SidebarService::groups() as $g) {
            foreach ($g['items'] as $it) {
                if ($it['module'] === $module) {
                    return $it['perm'];
                }
            }
        }
        return null;
    }

    private function handlePostAction(PDO $pdo, array $user, Request $request): array
    {
        $op = (string) $request->input('op', '');
        $uid = (int) $user['id'];
        $roleId = (int) $user['role_id'];

        try {
            if ($op === 'mark_attendance') {
                if (!Permissions::can($pdo, $roleId, 'attendance.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $stuId = (int) $request->input('student_id', 0);
                if (!\Yserf\Policies\AccessPolicy::canAccessStudentRecord($pdo, $user, $stuId)) {
                    throw new \RuntimeException('Access denied for this student record.');
                }
                $status = in_array($request->input('status'), ['present', 'absent', 'late'], true) ? (string) $request->input('status') : 'present';
                $date = Security::cleanText((string) ($request->input('attendance_date') ?: date('Y-m-d')), 10);
                $pdo->prepare(
                    'INSERT INTO attendance_records (student_id, attendance_date, status, marked_by)
                     VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE status = VALUES(status), marked_by = VALUES(marked_by)'
                )->execute([$stuId, $date, $status, $uid]);
                AuditService::log($pdo, $uid, 'attendance.mark', 'student', $stuId, null, ['date' => $date, 'status' => $status]);
                return ['type' => 'success', 'text' => 'Attendance saved.'];
            }

            if ($op === 'save_result') {
                if (!Permissions::can($pdo, $roleId, 'assessment.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $stuId = (int) $request->input('student_id', 0);
                if (!\Yserf\Policies\AccessPolicy::canAccessStudentRecord($pdo, $user, $stuId)) {
                    throw new \RuntimeException('Access denied for this student record.');
                }
                $t = min(100, max(0, (float) $request->input('theory_marks', 0)));
                $l = min(100, max(0, (float) $request->input('lab_marks', 0)));
                $f = min(100, max(0, (float) $request->input('field_marks', 0)));
                $total = $t + $l + $f;
                $pct = round(($total / 300) * 100, 2);
                $grade = $pct >= 90 ? 'O' : ($pct >= 80 ? 'A+' : ($pct >= 70 ? 'A' : ($pct >= 60 ? 'B+' : ($pct >= 50 ? 'B' : 'C'))));
                $pdo->prepare(
                    'INSERT INTO results (student_id, theory_marks, lab_marks, field_marks, total_marks, percentage, grade, published_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, NOW())'
                )->execute([$stuId, $t, $l, $f, $total, $pct, $grade]);
                AuditService::log($pdo, $uid, 'result.save', 'student', $stuId, null, ['total' => $total, 'grade' => $grade]);
                return ['type' => 'success', 'text' => "Marks saved ({$total}/300, Grade {$grade})."];
            }

            if ($op === 'collect_fee') {
                if (!Permissions::can($pdo, $roleId, 'fees.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $stuId = (int) $request->input('student_id', 0);
                if (!\Yserf\Policies\AccessPolicy::canAccessStudentRecord($pdo, $user, $stuId)) {
                    throw new \RuntimeException('Access denied for this student record.');
                }
                $amt = (float) $request->input('amount', 0);
                if ($amt <= 0) {
                    throw new \RuntimeException('Fee amount must be greater than zero.');
                }
                $mode = Security::cleanText((string) $request->input('payment_mode', 'UPI'), 40);
                $receipt = SerialAllocator::next($pdo, 'YSERF-FEE');
                $pdo->prepare('INSERT INTO fee_payments (receipt_no, student_id, amount, payment_mode, status, collected_by) VALUES (?, ?, ?, ?, "paid", ?)')
                    ->execute([$receipt, $stuId, $amt, $mode, $uid]);
                $stuNameStmt = $pdo->prepare('SELECT full_name FROM students WHERE id = ? LIMIT 1');
                $stuNameStmt->execute([$stuId]);
                $stuName = (string) $stuNameStmt->fetchColumn();
                $pdo->prepare('INSERT INTO documents (student_id, document_type, serial_number, verification_token, holder_name, template_theme, status, issued_by) VALUES (?, "Fee Receipt", ?, ?, ?, "emerald", "issued", ?)')
                    ->execute([$stuId, $receipt, SerialAllocator::verificationToken(), $stuName ?: 'Student', $uid]);
                AuditService::log($pdo, $uid, 'fee.collect', 'fee_payment', $stuId, null, ['receipt' => $receipt, 'amount' => $amt]);
                return ['type' => 'success', 'text' => "Fee collected. Receipt {$receipt} issued."];
            }

            if ($op === 'submit_research') {
                if (!Permissions::can($pdo, $roleId, 'research.submit')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $ref = SerialAllocator::next($pdo, 'RES');
                $pdo->prepare('INSERT INTO research_submissions (user_id, department_id, submission_ref, title, authors, category, abstract, status) VALUES (?, ?, ?, ?, ?, ?, ?, "submitted")')
                    ->execute([
                        $uid,
                        $user['department_id'],
                        $ref,
                        Security::cleanText((string) $request->input('title', ''), 255),
                        Security::cleanText((string) $request->input('authors', $user['name']), 255),
                        Security::cleanText((string) $request->input('category', 'Journal Article'), 80),
                        Security::cleanMultiline((string) $request->input('abstract', ''), 3000),
                    ]);
                return ['type' => 'success', 'text' => "Manuscript submitted ({$ref})."];
            }

            if ($op === 'approve_volunteer') {
                if (!Permissions::can($pdo, $roleId, 'volunteer.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $appId = (int) $request->input('application_id', 0);
                $stmt = $pdo->prepare('SELECT * FROM volunteer_applications WHERE id = ? LIMIT 1');
                $stmt->execute([$appId]);
                $va = $stmt->fetch();
                if ($va) {
                    $code = SerialAllocator::next($pdo, 'VOL');
                    $serial = SerialAllocator::next($pdo, 'YSERF-VOL');
                    $pdo->prepare('INSERT INTO volunteers (application_id, volunteer_code, full_name, email, phone, skills, availability, id_card_serial, status, joined_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, "active", CURDATE())')
                        ->execute([$appId, $code, $va['full_name'], $va['email'], $va['phone'], $va['skills'], $va['availability'], $serial]);
                    $pdo->prepare('UPDATE volunteer_applications SET status = "approved" WHERE id = ?')->execute([$appId]);
                    $pdo->prepare('INSERT INTO documents (document_type, serial_number, verification_token, holder_name, template_theme, status, issued_by) VALUES ("Volunteer ID Card", ?, ?, ?, "emerald", "issued", ?)')
                        ->execute([$serial, SerialAllocator::verificationToken(), $va['full_name'], $uid]);
                    return ['type' => 'success', 'text' => "Volunteer approved ({$code}) with ID {$serial}."];
                }
            }

            if ($op === 'record_finance') {
                if (!Permissions::can($pdo, $roleId, 'finance.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $voucher = SerialAllocator::next($pdo, 'VCH');
                $pdo->prepare('INSERT INTO finance_transactions (voucher_no, txn_type, category, description, amount, txn_date, approval_status, created_by) VALUES (?, ?, ?, ?, ?, ?, "pending", ?)')
                    ->execute([
                        $voucher,
                        $request->input('txn_type') === 'income' ? 'income' : 'expense',
                        Security::cleanText((string) $request->input('category', 'General'), 80),
                        Security::cleanText((string) $request->input('description', ''), 255),
                        (float) $request->input('amount', 0),
                        Security::cleanText((string) ($request->input('txn_date') ?: date('Y-m-d')), 10),
                        $uid,
                    ]);
                return ['type' => 'success', 'text' => "Transaction {$voucher} submitted for approval."];
            }

            if ($op === 'create_user') {
                if (!Permissions::can($pdo, $roleId, 'admin.users')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $name = Security::cleanText((string) $request->input('name', ''), 150);
                $email = strtolower(Security::cleanText((string) $request->input('email', ''), 190));
                $username = strtolower(Security::cleanText((string) $request->input('username', ''), 80));
                $assignRoleId = (int) $request->input('role_id', 0);
                $deptId = $request->input('department_id') !== '' ? (int) $request->input('department_id') : null;
                $pw = (string) $request->input('password', '');
                if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 8) {
                    throw new \RuntimeException('Valid name, email, and password (min 8 chars) required.');
                }
                $pdo->prepare('INSERT INTO users (role_id, username, name, email, password_hash, department_id, active, status) VALUES (?, ?, ?, ?, ?, ?, 1, "active")')
                    ->execute([$assignRoleId, $username ?: null, $name, $email, password_hash($pw, PASSWORD_BCRYPT), $deptId]);
                $newUid = (int) $pdo->lastInsertId();
                $pdo->prepare('INSERT INTO user_roles (user_id, role_id, department_id, is_primary, approved_by, approved_at, active) VALUES (?, ?, ?, 1, ?, NOW(), 1)')
                    ->execute([$newUid, $assignRoleId, $deptId, $uid]);
                AuditService::log($pdo, $uid, 'user.create', 'user', $newUid, null, ['email' => $email, 'role_id' => $assignRoleId]);
                return ['type' => 'success', 'text' => "User {$name} created with individual account."];
            }

            if ($op === 'toggle_user_status') {
                if (!Permissions::can($pdo, $roleId, 'admin.users')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $targetId = (int) $request->input('target_user_id', 0);
                if ($targetId === $uid) {
                    throw new \RuntimeException('You cannot suspend your own active session account.');
                }
                $newStatus = $request->input('new_status') === 'suspended' ? 'suspended' : 'active';
                $activeFlag = $newStatus === 'active' ? 1 : 0;
                $pdo->prepare('UPDATE users SET status = ?, active = ? WHERE id = ?')->execute([$newStatus, $activeFlag, $targetId]);
                AuditService::log($pdo, $uid, 'user.status', 'user', $targetId, null, ['status' => $newStatus]);
                return ['type' => 'success', 'text' => "User #{$targetId} set to {$newStatus}."];
            }

            if ($op === 'save_cms_post') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $postId = (int) $request->input('post_id', 0);
                $postType = in_array($request->input('post_type'), ['news', 'gallery', 'announcement', 'banner', 'policy'], true)
                    ? (string) $request->input('post_type') : 'news';
                $titleEn = Security::cleanText((string) $request->input('title_en', ''), 255);
                if ($titleEn === '') {
                    throw new \RuntimeException('English title is required.');
                }
                $titleHi = Security::cleanText((string) $request->input('title_hi', ''), 255);
                $summaryEn = Security::cleanMultiline((string) $request->input('summary_en', ''), 1500);
                $summaryHi = Security::cleanMultiline((string) $request->input('summary_hi', ''), 1500);
                $contentEn = Security::cleanMultiline((string) $request->input('content_en', ''), 10000);
                $contentHi = Security::cleanMultiline((string) $request->input('content_hi', ''), 10000);
                $category = Security::cleanText((string) $request->input('category', 'General'), 80);
                $authorName = Security::cleanText((string) $request->input('author_name', $user['name']), 150);
                $imagePath = Security::cleanText((string) $request->input('image_path', ''), 255);
                $publishedAt = Security::cleanText((string) ($request->input('published_at') ?: date('Y-m-d')), 10);
                $startsAt = Security::cleanText((string) $request->input('starts_at', ''), 10) ?: null;
                $endsAt = Security::cleanText((string) $request->input('ends_at', ''), 10) ?: null;
                $seoTitle = Security::cleanText((string) $request->input('seo_title', ''), 190);
                $seoDesc = Security::cleanText((string) $request->input('seo_description', ''), 255);
                $seoKeywords = Security::cleanText((string) $request->input('seo_keywords', ''), 255);
                $priority = max(1, (int) $request->input('priority', 10));
                $targetStatus = CmsWorkflowService::resolveTargetStatus($pdo, $user, (string) $request->input('status', 'draft'));
                $approvedBy = in_array($targetStatus, ['approved', 'published'], true) ? $uid : null;
                $slug = preg_replace('/[^a-z0-9-]+/', '-', strtolower($titleEn));
                $slug = trim((string) $slug, '-') ?: ($postType . '-' . time());

                if ($postId > 0) {
                    $pdo->prepare(
                        'UPDATE cms_posts
                         SET post_type = ?, slug = ?, title_en = ?, title_hi = ?, summary_en = ?, summary_hi = ?,
                             content_en = ?, content_hi = ?, image_path = ?, category = ?, author_name = ?, priority = ?,
                             published_at = ?, starts_at = ?, ends_at = ?, seo_title = ?, seo_description = ?, seo_keywords = ?,
                             status = ?, approved_by = COALESCE(?, approved_by)
                         WHERE id = ? AND deleted_at IS NULL'
                    )->execute([
                        $postType, $slug . '-' . $postId, $titleEn, $titleHi ?: null, $summaryEn ?: null, $summaryHi ?: null,
                        $contentEn ?: null, $contentHi ?: null, $imagePath ?: null, $category, $authorName, $priority,
                        $publishedAt, $startsAt, $endsAt, $seoTitle ?: null, $seoDesc ?: null, $seoKeywords ?: null,
                        $targetStatus, $approvedBy, $postId,
                    ]);
                    CmsWorkflowService::recordRevision($pdo, 'cms_post', $postId, $request->all(), $targetStatus, $uid, 'Updated post');
                    AuditService::log($pdo, $uid, 'cms.post.update', 'cms_post', $postId, null, ['status' => $targetStatus]);
                    return ['type' => 'success', 'text' => "Post #{$postId} updated ({$targetStatus})."];
                }

                $pdo->prepare(
                    'INSERT INTO cms_posts
                     (post_type, slug, title_en, title_hi, summary_en, summary_hi, content_en, content_hi, image_path,
                      category, author_name, priority, published_at, starts_at, ends_at, seo_title, seo_description, seo_keywords,
                      status, submitted_by, approved_by)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([
                    $postType, $slug . '-' . substr((string) time(), -4), $titleEn, $titleHi ?: null, $summaryEn ?: null, $summaryHi ?: null,
                    $contentEn ?: null, $contentHi ?: null, $imagePath ?: null, $category, $authorName, $priority,
                    $publishedAt, $startsAt, $endsAt, $seoTitle ?: null, $seoDesc ?: null, $seoKeywords ?: null,
                    $targetStatus, $uid, $approvedBy,
                ]);
                $newId = (int) $pdo->lastInsertId();
                CmsWorkflowService::recordRevision($pdo, 'cms_post', $newId, $request->all(), $targetStatus, $uid, 'Created post');
                AuditService::log($pdo, $uid, 'cms.post.create', 'cms_post', $newId, null, ['status' => $targetStatus]);
                return ['type' => 'success', 'text' => "Post #{$newId} saved as {$targetStatus}."];
            }

            if ($op === 'transition_post') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $postId = (int) $request->input('post_id', 0);
                $newStatus = (string) $request->input('new_status', 'draft');
                $resolved = CmsWorkflowService::transitionPost($pdo, $user, $postId, $newStatus);
                return ['type' => 'success', 'text' => "Post #{$postId} moved to {$resolved}."];
            }

            if ($op === 'delete_cms_post') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $postId = (int) $request->input('post_id', 0);
                $pdo->prepare('UPDATE cms_posts SET deleted_at = NOW(), status = "archived" WHERE id = ?')->execute([$postId]);
                AuditService::log($pdo, $uid, 'cms.post.delete', 'cms_post', $postId, null, ['deleted' => true]);
                return ['type' => 'success', 'text' => "Post #{$postId} deleted safely."];
            }

            if ($op === 'save_page_section') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $secId = (int) $request->input('section_id', 0);
                $targetStatus = CmsWorkflowService::resolveTargetStatus($pdo, $user, (string) $request->input('status', 'published'));
                $pdo->prepare(
                    'UPDATE page_sections
                     SET badge_en = ?, badge_hi = ?, title_en = ?, title_hi = ?, subtitle_en = ?, subtitle_hi = ?,
                         body_en = ?, body_hi = ?, cta_primary_text_en = ?, cta_primary_text_hi = ?, cta_primary_url = ?,
                         cta_secondary_text_en = ?, cta_secondary_text_hi = ?, cta_secondary_url = ?,
                         image_path = ?, is_visible = ?, sort_order = ?, status = ?, updated_by = ?
                     WHERE id = ?'
                )->execute([
                    Security::cleanText((string) $request->input('badge_en', ''), 190) ?: null,
                    Security::cleanText((string) $request->input('badge_hi', ''), 190) ?: null,
                    Security::cleanText((string) $request->input('title_en', ''), 255),
                    Security::cleanText((string) $request->input('title_hi', ''), 255) ?: null,
                    Security::cleanText((string) $request->input('subtitle_en', ''), 255) ?: null,
                    Security::cleanText((string) $request->input('subtitle_hi', ''), 255) ?: null,
                    Security::cleanMultiline((string) $request->input('body_en', ''), 3000) ?: null,
                    Security::cleanMultiline((string) $request->input('body_hi', ''), 3000) ?: null,
                    Security::cleanText((string) $request->input('cta_primary_text_en', ''), 120) ?: null,
                    Security::cleanText((string) $request->input('cta_primary_text_hi', ''), 120) ?: null,
                    Security::cleanText((string) $request->input('cta_primary_url', ''), 255) ?: null,
                    Security::cleanText((string) $request->input('cta_secondary_text_en', ''), 120) ?: null,
                    Security::cleanText((string) $request->input('cta_secondary_text_hi', ''), 120) ?: null,
                    Security::cleanText((string) $request->input('cta_secondary_url', ''), 255) ?: null,
                    Security::cleanText((string) $request->input('image_path', ''), 255) ?: null,
                    !empty($request->input('is_visible')) ? 1 : 0,
                    max(1, (int) $request->input('sort_order', 1)),
                    $targetStatus,
                    $uid,
                    $secId,
                ]);
                CmsWorkflowService::recordRevision($pdo, 'page_section', $secId, $request->all(), $targetStatus, $uid, 'Updated landing section');
                AuditService::log($pdo, $uid, 'cms.section.update', 'page_section', $secId, null, ['status' => $targetStatus]);
                return ['type' => 'success', 'text' => "Landing section #{$secId} updated ({$targetStatus})."];
            }

            if ($op === 'save_cms_page') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $pageId = (int) $request->input('page_id', 0);
                $targetStatus = CmsWorkflowService::resolveTargetStatus($pdo, $user, (string) $request->input('status', 'published'));
                $pdo->prepare(
                    'UPDATE cms_pages
                     SET title_en = ?, title_hi = ?, body_en = ?, body_hi = ?, seo_title = ?, seo_description = ?,
                         meta_keywords = ?, canonical_url = ?, robots_index = ?, status = ?, updated_by = ?
                     WHERE id = ?'
                )->execute([
                    Security::cleanText((string) $request->input('title_en', ''), 190),
                    Security::cleanText((string) $request->input('title_hi', ''), 190) ?: null,
                    Security::cleanMultiline((string) $request->input('body_en', ''), 15000),
                    Security::cleanMultiline((string) $request->input('body_hi', ''), 15000) ?: null,
                    Security::cleanText((string) $request->input('seo_title', ''), 190) ?: null,
                    Security::cleanText((string) $request->input('seo_description', ''), 255) ?: null,
                    Security::cleanText((string) $request->input('meta_keywords', ''), 255) ?: null,
                    Security::cleanText((string) $request->input('canonical_url', ''), 255) ?: null,
                    Security::cleanText((string) $request->input('robots_index', 'index,follow'), 40),
                    $targetStatus,
                    $uid,
                    $pageId,
                ]);
                AuditService::log($pdo, $uid, 'cms.page.update', 'cms_page', $pageId, null, ['status' => $targetStatus]);
                return ['type' => 'success', 'text' => "CMS page #{$pageId} saved ({$targetStatus})."];
            }

            if ($op === 'save_nav_item') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $navId = (int) $request->input('nav_id', 0);
                $parentId = $request->input('parent_id') !== '' && $request->input('parent_id') !== null ? (int) $request->input('parent_id') : null;
                $labelEn = Security::cleanText((string) $request->input('label_en', ''), 150);
                $labelHi = Security::cleanText((string) $request->input('label_hi', ''), 150);
                $url = Security::cleanText((string) $request->input('url', ''), 255);
                $icon = preg_replace('/[^a-z0-9-]/', '', strtolower((string) $request->input('icon', 'bi-link-45deg'))) ?: 'bi-link-45deg';
                $sortOrder = max(1, (int) $request->input('sort_order', 10));
                $isActive = !empty($request->input('is_active')) ? 1 : 0;
                $isExternal = !empty($request->input('is_external')) ? 1 : 0;

                if ($navId > 0) {
                    $pdo->prepare(
                        'UPDATE navigation_items
                         SET parent_id = ?, label_en = ?, label_hi = ?, url = ?, icon = ?, is_external = ?, is_active = ?, sort_order = ?
                         WHERE id = ?'
                    )->execute([$parentId, $labelEn, $labelHi ?: null, $url ?: null, $icon, $isExternal, $isActive, $sortOrder, $navId]);
                    AuditService::log($pdo, $uid, 'cms.nav.update', 'navigation_item', $navId);
                    return ['type' => 'success', 'text' => "Menu item #{$navId} updated."];
                }

                $itemKey = preg_replace('/[^a-z0-9_]+/', '_', strtolower($labelEn)) . '_' . substr((string) time(), -4);
                $pdo->prepare(
                    'INSERT INTO navigation_items (menu_location, parent_id, item_key, label_en, label_hi, url, icon, is_external, is_active, sort_order)
                     VALUES ("public_sidebar", ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([$parentId, $itemKey, $labelEn, $labelHi ?: null, $url ?: null, $icon, $isExternal, $isActive, $sortOrder]);
                AuditService::log($pdo, $uid, 'cms.nav.create', 'navigation_item', (int) $pdo->lastInsertId());
                return ['type' => 'success', 'text' => "Menu item '{$labelEn}' added to Public Sidebar."];
            }

            if ($op === 'delete_nav_item') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $navId = (int) $request->input('nav_id', 0);
                $pdo->prepare('DELETE FROM navigation_items WHERE id = ?')->execute([$navId]);
                AuditService::log($pdo, $uid, 'cms.nav.delete', 'navigation_item', $navId);
                return ['type' => 'success', 'text' => "Menu item #{$navId} deleted."];
            }

            if ($op === 'upload_media') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $res = MediaService::upload($pdo, $_FILES['media_file'] ?? [], $request->all(), $uid);
                return ['type' => 'success', 'text' => "Uploaded media: {$res['file_path']}"];
            }

            if ($op === 'delete_media') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                MediaService::delete($pdo, (int) $request->input('media_id', 0), $uid);
                return ['type' => 'success', 'text' => 'Media item deleted.'];
            }

            if ($op === 'approve_registration') {
                if (!Permissions::can($pdo, $roleId, 'admin.users') && !Permissions::can($pdo, $roleId, 'approvals.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $appId = (int) $request->input('application_id', 0);
                $deptId = !empty($request->input('department_id')) ? (int) $request->input('department_id') : null;
                $instId = !empty($request->input('institution_id')) ? (int) $request->input('institution_id') : null;
                $notes = (string) $request->input('notes', '');
                AuthWorkflowService::approveRegistration($pdo, $uid, $appId, $deptId, $instId, $notes);
                return ['type' => 'success', 'text' => "Registration application #{$appId} approved and account activated."];
            }

            if ($op === 'reject_registration') {
                if (!Permissions::can($pdo, $roleId, 'admin.users') && !Permissions::can($pdo, $roleId, 'approvals.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $appId = (int) $request->input('application_id', 0);
                $reason = (string) $request->input('reason', '');
                AuthWorkflowService::rejectRegistration($pdo, $uid, $appId, $reason);
                return ['type' => 'warning', 'text' => "Registration application #{$appId} rejected."];
            }

            if ($op === 'update_user_status') {
                if (!Permissions::can($pdo, $roleId, 'admin.users')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $targetId = (int) $request->input('target_user_id', 0);
                $newStatus = Security::cleanText((string) $request->input('new_status', 'active'), 24);
                $reason = (string) $request->input('reason', '');
                AuthWorkflowService::updateUserStatus($pdo, $uid, $targetId, $newStatus, $reason);
                return ['type' => 'success', 'text' => "Updated user #{$targetId} status to {$newStatus}."];
            }

            if ($op === 'sync_user_roles') {
                if (!Permissions::can($pdo, $roleId, 'admin.users') || !Permissions::can($pdo, $roleId, 'admin.roles')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $targetId = (int) $request->input('target_user_id', 0);
                $roleIds = (array) $request->input('role_ids', []);
                $primaryRoleId = (int) $request->input('primary_role_id', 0);
                $deptId = !empty($request->input('department_id')) ? (int) $request->input('department_id') : null;
                $instId = !empty($request->input('institution_id')) ? (int) $request->input('institution_id') : null;
                AuthWorkflowService::syncUserRoles($pdo, $uid, $targetId, $roleIds, $primaryRoleId, $deptId, $instId);
                return ['type' => 'success', 'text' => "Updated roles & institutional scope for user #{$targetId}."];
            }

            if ($op === 'save_org_settings') {
                if (!Permissions::can($pdo, $roleId, 'cms.manage') && !Permissions::can($pdo, $roleId, 'admin.settings')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $allowedKeys = ['brand_logo_path', 'brand_short', 'estd_year', 'org_name_en', 'org_name_hi', 'motto_en', 'motto_hi', 'reg_office', 'contact_email', 'contact_phone', 'statutory_status', 'footer_about_en', 'footer_about_hi', 'copyright_text'];
                $stmt = $pdo->prepare('INSERT INTO org_settings (setting_key, setting_value, setting_group) VALUES (?, ?, "cms") ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
                foreach ($allowedKeys as $k) {
                    $val = $request->input($k);
                    if ($val !== null) {
                        $stmt->execute([$k, Security::cleanMultiline((string) $val, 1000)]);
                    }
                }
                AuditService::log($pdo, $uid, 'cms.settings.update', 'org_settings', null);
                return ['type' => 'success', 'text' => 'Website branding, contact & footer settings saved.'];
            }

            if ($op === 'save_course_pricing') {
                if (!Permissions::can($pdo, $roleId, 'fees.manage') && !Permissions::can($pdo, $roleId, 'academic.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $courseId = (int) $request->input('course_id', 0);
                if ($courseId <= 0) {
                    throw new \RuntimeException('Invalid course selected.');
                }
                $isFree = !empty($request->input('is_free')) ? 1 : 0;
                $skillLevel = in_array($request->input('skill_level'), ['Beginner', 'Intermediate', 'Advanced'], true)
                    ? (string) $request->input('skill_level') : 'Beginner';
                $durationHours = max(1, (int) $request->input('duration_hours', 120));
                $durationLabel = Security::cleanText((string) $request->input('duration', '3 Months'), 100) ?: '3 Months';
                $baseFee = $isFree ? 0.0 : max(0.0, round((float) $request->input('base_fee', 0), 2));
                $enrollFee = $isFree ? 0.0 : max(0.0, round((float) $request->input('enrollment_fee', 0), 2));
                $certMode = in_array($request->input('certification_mode'), ['included', 'paid_optional', 'premium_only', 'not_applicable'], true)
                    ? (string) $request->input('certification_mode') : 'paid_optional';
                $certExam = in_array($certMode, ['included', 'not_applicable'], true) ? 0.0 : max(0.0, round((float) $request->input('cert_exam_fee', 0), 2));
                $certIssuance = in_array($certMode, ['included', 'not_applicable'], true) ? 0.0 : max(0.0, round((float) $request->input('cert_issuance_fee', 0), 2));
                $practicalFee = in_array($certMode, ['included', 'not_applicable'], true) ? 0.0 : max(0.0, round((float) $request->input('practical_assessment_fee', 0), 2));
                $pkgDisc = min(50.0, max(0.0, round((float) $request->input('package_discount_pct', 0), 2)));
                $pricingActive = !empty($request->input('pricing_active')) ? 1 : 0;
                $status = in_array($request->input('status'), ['published', 'draft'], true) ? (string) $request->input('status') : 'published';
                $notes = Security::cleanText((string) $request->input('pricing_notes', ''), 255);

                $pdo->prepare(
                    'UPDATE courses
                     SET skill_level = ?, duration = ?, duration_hours = ?, enrollment_fee = ?, base_fee = ?, fees = ?,
                         certification_mode = ?, cert_exam_fee = ?, cert_issuance_fee = ?, practical_assessment_fee = ?,
                         package_discount_pct = ?, is_free = ?, pricing_active = ?, status = ?, pricing_notes = ?
                     WHERE id = ?'
                )->execute([
                    $skillLevel, $durationLabel, $durationHours, $enrollFee, $baseFee, $baseFee,
                    $certMode, $certExam, $certIssuance, $practicalFee,
                    $pkgDisc, $isFree, $pricingActive, $status, $notes ?: null, $courseId,
                ]);
                AuditService::log($pdo, $uid, 'pricing.course.update', 'course', $courseId, null, [
                    'base_fee' => $baseFee, 'cert_mode' => $certMode, 'is_free' => $isFree, 'pricing_active' => $pricingActive,
                ], 'Updated course pricing configuration');
                return ['type' => 'success', 'text' => "Course #{$courseId} pricing & certification updated dynamically across public catalog and checkout."];
            }

            if ($op === 'save_program') {
                if (!Permissions::can($pdo, $roleId, 'fees.manage') && !Permissions::can($pdo, $roleId, 'academic.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $programId = (int) $request->input('program_id', 0);
                $code = strtoupper(Security::cleanText((string) $request->input('code', ''), 50));
                $titleEn = Security::cleanText((string) $request->input('title_en', ''), 190);
                $titleHi = Security::cleanText((string) $request->input('title_hi', ''), 190);
                $descEn = Security::cleanMultiline((string) $request->input('description_en', ''), 1500);
                $deptId = $request->input('department_id') !== '' && $request->input('department_id') !== null ? (int) $request->input('department_id') : null;
                $skillLevel = in_array($request->input('skill_level'), ['Beginner', 'Intermediate', 'Advanced'], true) ? (string) $request->input('skill_level') : 'Intermediate';
                $durationLabel = Security::cleanText((string) $request->input('duration_label', '6 Months'), 100);
                $pricingMode = in_array($request->input('pricing_mode'), ['auto_calculated', 'fixed_override', 'free'], true) ? (string) $request->input('pricing_mode') : 'auto_calculated';
                $bundleDisc = min(80.0, max(0.0, round((float) $request->input('bundle_discount_pct', 0), 2)));
                $fixedPrice = max(0.0, round((float) $request->input('fixed_price', 0), 2));
                $certIncluded = !empty($request->input('cert_included')) ? 1 : 0;
                $certFee = $certIncluded ? 0.0 : max(0.0, round((float) $request->input('cert_fee', 0), 2));
                $scholarshipEligible = !empty($request->input('scholarship_eligible')) ? 1 : 0;
                $status = in_array($request->input('status'), ['published', 'draft', 'inactive'], true) ? (string) $request->input('status') : 'published';
                $courseIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('course_ids', [])))));

                if ($code === '' || $titleEn === '') {
                    throw new \RuntimeException('Program code and English title are required.');
                }

                $pdo->beginTransaction();
                if ($programId > 0) {
                    $pdo->prepare(
                        'UPDATE programs
                         SET code = ?, department_id = ?, title_en = ?, title_hi = ?, description_en = ?,
                             skill_level = ?, duration_label = ?, pricing_mode = ?, bundle_discount_pct = ?, fixed_price = ?,
                             cert_included = ?, cert_fee = ?, scholarship_eligible = ?, status = ?
                         WHERE id = ?'
                    )->execute([
                        $code, $deptId, $titleEn, $titleHi ?: null, $descEn ?: null,
                        $skillLevel, $durationLabel, $pricingMode, $bundleDisc, $fixedPrice,
                        $certIncluded, $certFee, $scholarshipEligible, $status, $programId,
                    ]);
                } else {
                    $pdo->prepare(
                        'INSERT INTO programs (code, department_id, title_en, title_hi, description_en, skill_level, duration_label, pricing_mode, bundle_discount_pct, fixed_price, cert_included, cert_fee, scholarship_eligible, image_path, status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "assets/images/courses/it-classroom.webp", ?)'
                    )->execute([
                        $code, $deptId, $titleEn, $titleHi ?: null, $descEn ?: null,
                        $skillLevel, $durationLabel, $pricingMode, $bundleDisc, $fixedPrice,
                        $certIncluded, $certFee, $scholarshipEligible, $status,
                    ]);
                    $programId = (int) $pdo->lastInsertId();
                }

                $pdo->prepare('DELETE FROM program_courses WHERE program_id = ?')->execute([$programId]);
                $insLink = $pdo->prepare('INSERT INTO program_courses (program_id, course_id, sort_order, is_mandatory) VALUES (?, ?, ?, 1)');
                foreach ($courseIds as $idx => $cid) {
                    $insLink->execute([$programId, $cid, $idx + 1]);
                }
                $pdo->commit();
                AuditService::log($pdo, $uid, 'pricing.program.save', 'program', $programId, null, ['code' => $code, 'courses' => count($courseIds)], 'Saved program bundle & courses');
                return ['type' => 'success', 'text' => "Program {$code} saved with " . count($courseIds) . ' linked courses.'];
            }

            if ($op === 'save_promotion') {
                if (!Permissions::can($pdo, $roleId, 'fees.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $promoId = (int) $request->input('promo_id', 0);
                $code = strtoupper(preg_replace('/[^A-Z0-9_-]/', '', (string) $request->input('code', '')));
                $titleEn = Security::cleanText((string) $request->input('title_en', ''), 160);
                $promoType = in_array($request->input('promo_type'), ['promotional', 'scholarship', 'coupon'], true) ? (string) $request->input('promo_type') : 'scholarship';
                $scopeType = in_array($request->input('scope_type'), ['global', 'category', 'course', 'program'], true) ? (string) $request->input('scope_type') : 'global';
                $scopeVal = Security::cleanText((string) $request->input('scope_value', ''), 150) ?: null;
                $discType = $request->input('discount_type') === 'fixed' ? 'fixed' : 'percentage';
                $discVal = max(0.0, round((float) $request->input('discount_value', 0), 2));
                if ($discType === 'percentage') {
                    $discVal = min(100.0, $discVal);
                }
                $appliesCert = !empty($request->input('applies_to_cert')) ? 1 : 0;
                $startsAt = Security::cleanText((string) $request->input('starts_at', ''), 19);
                $endsAt = Security::cleanText((string) $request->input('ends_at', ''), 19);
                $startsDt = $startsAt !== '' ? str_replace('T', ' ', $startsAt) . (strlen($startsAt) === 16 ? ':00' : '') : null;
                $endsDt = $endsAt !== '' ? str_replace('T', ' ', $endsAt) . (strlen($endsAt) === 16 ? ':00' : '') : null;
                $active = !empty($request->input('active')) ? 1 : 0;
                $note = Security::cleanText((string) $request->input('eligibility_note', ''), 255);

                if ($code === '' || $titleEn === '') {
                    throw new \RuntimeException('Promotion code and English title are required.');
                }

                if ($promoId > 0) {
                    $pdo->prepare(
                        'UPDATE pricing_promotions
                         SET code = ?, title_en = ?, promo_type = ?, scope_type = ?, scope_value = ?, discount_type = ?, discount_value = ?, applies_to_cert = ?, starts_at = ?, ends_at = ?, active = ?, eligibility_note = ?
                         WHERE id = ?'
                    )->execute([$code, $titleEn, $promoType, $scopeType, $scopeVal, $discType, $discVal, $appliesCert, $startsDt, $endsDt, $active, $note ?: null, $promoId]);
                } else {
                    $pdo->prepare(
                        'INSERT INTO pricing_promotions (code, title_en, promo_type, scope_type, scope_value, discount_type, discount_value, applies_to_cert, starts_at, ends_at, active, eligibility_note)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    )->execute([$code, $titleEn, $promoType, $scopeType, $scopeVal, $discType, $discVal, $appliesCert, $startsDt, $endsDt, $active, $note ?: null]);
                    $promoId = (int) $pdo->lastInsertId();
                }
                AuditService::log($pdo, $uid, 'pricing.promo.save', 'pricing_promotion', $promoId, null, ['code' => $code, 'active' => $active], 'Saved promotion / scholarship');
                return ['type' => 'success', 'text' => "Promotion / Scholarship {$code} saved."];
            }

            if ($op === 'toggle_promotion') {
                if (!Permissions::can($pdo, $roleId, 'fees.manage')) {
                    throw new \RuntimeException('Permission denied.');
                }
                $promoId = (int) $request->input('promo_id', 0);
                $newActive = !empty($request->input('active')) ? 1 : 0;
                $pdo->prepare('UPDATE pricing_promotions SET active = ? WHERE id = ?')->execute([$newActive, $promoId]);
                AuditService::log($pdo, $uid, 'pricing.promo.toggle', 'pricing_promotion', $promoId, null, ['active' => $newActive]);
                return ['type' => 'success', 'text' => "Promotion #{$promoId} updated."];
            }
        } catch (\Throwable $e) {
            return ['type' => 'danger', 'text' => $e->getMessage()];
        }

        return ['type' => 'info', 'text' => 'No action performed.'];
    }

    private function loadModuleData(PDO $pdo, array $user, string $module, string $section): array
    {
        $slug = (string) $user['role_slug'];
        $uid = (int) $user['id'];
        $email = (string) $user['email'];
        $deptId = $user['department_id'] ?? null;

        switch ($module) {
            case 'overview':
                return [
                    'title' => $section === 'tasks' ? 'My Tasks' : 'Recent Institutional Activity',
                    'tasks' => $pdo->query("SELECT * FROM user_tasks ORDER BY created_at DESC LIMIT 20")->fetchAll(),
                    'logs' => $pdo->query("SELECT a.*, u.name AS actor_name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.created_at DESC LIMIT 30")->fetchAll(),
                    'enquiries' => $pdo->query("SELECT * FROM contact_enquiries ORDER BY submitted_at DESC LIMIT 20")->fetchAll(),
                ];

            case 'organisation':
                return [
                    'title' => 'Organisation & Structure',
                    'settings' => $pdo->query('SELECT * FROM org_settings')->fetchAll(),
                    'departments' => $pdo->query('SELECT * FROM departments ORDER BY sort_order ASC')->fetchAll(),
                    'institutions' => $pdo->query('SELECT * FROM institutions ORDER BY id ASC')->fetchAll(),
                    'staff' => $pdo->query('SELECT u.id, u.name, u.email, u.phone, r.display_name_en AS role_name, d.name_en AS dept_name FROM users u INNER JOIN roles r ON r.id = u.role_id LEFT JOIN departments d ON d.id = u.department_id WHERE r.slug NOT IN ("student","donor","public_user") ORDER BY u.id ASC')->fetchAll(),
                ];

            case 'academic':
                $isStudent = $slug === 'student';
                $stuSql = 'SELECT s.*, c.title_en AS course_title, d.name_en AS dept_name FROM students s LEFT JOIN courses c ON c.id = s.course_id LEFT JOIN departments d ON d.id = s.department_id';
                if ($isStudent) {
                    $stuStmt = $pdo->prepare($stuSql . ' WHERE s.user_id = ? OR LOWER(s.email) = LOWER(?)');
                    $stuStmt->execute([$uid, $email]);
                    $students = $stuStmt->fetchAll();
                } elseif ($slug === 'department_head' && $deptId) {
                    $stuStmt = $pdo->prepare($stuSql . ' WHERE s.department_id = ?');
                    $stuStmt->execute([(int) $deptId]);
                    $students = $stuStmt->fetchAll();
                } else {
                    $students = $pdo->query($stuSql . ' ORDER BY s.id DESC')->fetchAll();
                }

                if ($isStudent) {
                    $appStmt = $pdo->prepare('SELECT a.*, COALESCE(c.title_en, p.title_en) AS course_title FROM admission_applications a LEFT JOIN courses c ON c.id = a.course_id LEFT JOIN programs p ON p.id = a.program_id WHERE LOWER(a.email) = LOWER(?) ORDER BY a.submitted_at DESC');
                    $appStmt->execute([$email]);
                    $applications = $appStmt->fetchAll();

                    $attStmt = $pdo->prepare('SELECT ar.*, s.full_name, s.registration_no FROM attendance_records ar INNER JOIN students s ON s.id = ar.student_id WHERE (s.user_id = ? OR LOWER(s.email) = LOWER(?)) ORDER BY ar.attendance_date DESC LIMIT 50');
                    $attStmt->execute([$uid, $email]);
                    $attendance = $attStmt->fetchAll();

                    $resStmt = $pdo->prepare('SELECT r.*, s.full_name, s.registration_no, c.title_en AS course_title FROM results r INNER JOIN students s ON s.id = r.student_id LEFT JOIN courses c ON c.id = s.course_id WHERE (s.user_id = ? OR LOWER(s.email) = LOWER(?)) AND r.published_at IS NOT NULL ORDER BY r.id DESC');
                    $resStmt->execute([$uid, $email]);
                    $results = $resStmt->fetchAll();
                } elseif ($slug === 'department_head' && $deptId) {
                    $appStmt = $pdo->prepare('SELECT a.*, COALESCE(c.title_en, p.title_en) AS course_title FROM admission_applications a LEFT JOIN courses c ON c.id = a.course_id LEFT JOIN programs p ON p.id = a.program_id WHERE c.department_id = ? ORDER BY a.submitted_at DESC');
                    $appStmt->execute([(int) $deptId]);
                    $applications = $appStmt->fetchAll();

                    $attStmt = $pdo->prepare('SELECT ar.*, s.full_name, s.registration_no FROM attendance_records ar INNER JOIN students s ON s.id = ar.student_id WHERE s.department_id = ? ORDER BY ar.attendance_date DESC LIMIT 50');
                    $attStmt->execute([(int) $deptId]);
                    $attendance = $attStmt->fetchAll();

                    $resStmt = $pdo->prepare('SELECT r.*, s.full_name, s.registration_no, c.title_en AS course_title FROM results r INNER JOIN students s ON s.id = r.student_id LEFT JOIN courses c ON c.id = s.course_id WHERE s.department_id = ? ORDER BY r.id DESC');
                    $resStmt->execute([(int) $deptId]);
                    $results = $resStmt->fetchAll();
                } else {
                    $applications = $pdo->query('SELECT a.*, COALESCE(c.title_en, p.title_en) AS course_title FROM admission_applications a LEFT JOIN courses c ON c.id = a.course_id LEFT JOIN programs p ON p.id = a.program_id ORDER BY a.submitted_at DESC')->fetchAll();
                    $attendance = $pdo->query('SELECT ar.*, s.full_name, s.registration_no FROM attendance_records ar INNER JOIN students s ON s.id = ar.student_id ORDER BY ar.attendance_date DESC LIMIT 50')->fetchAll();
                    $results = $pdo->query('SELECT r.*, s.full_name, s.registration_no, c.title_en AS course_title FROM results r INNER JOIN students s ON s.id = r.student_id LEFT JOIN courses c ON c.id = s.course_id ORDER BY r.id DESC')->fetchAll();
                }

                return [
                    'title' => 'Academic Management — ' . ucfirst(str_replace('-', ' ', $section)),
                    'courses' => $pdo->query('SELECT c.*, d.name_en AS dept_name FROM courses c LEFT JOIN departments d ON d.id = c.department_id ORDER BY c.code ASC')->fetchAll(),
                    'batches' => $pdo->query('SELECT b.*, c.title_en AS course_title FROM batches b LEFT JOIN courses c ON c.id = b.course_id')->fetchAll(),
                    'applications' => $applications,
                    'students' => $students,
                    'attendance' => $attendance,
                    'results' => $results,
                ];

            case 'fees':
                $feeSql = 'SELECT fp.*, s.full_name, s.registration_no FROM fee_payments fp INNER JOIN students s ON s.id = fp.student_id';
                if ($slug === 'student') {
                    $stmt = $pdo->prepare($feeSql . ' WHERE s.user_id = ? OR LOWER(s.email) = LOWER(?) ORDER BY fp.paid_at DESC');
                    $stmt->execute([$uid, $email]);
                    $payments = $stmt->fetchAll();
                } else {
                    $payments = $pdo->query($feeSql . ' ORDER BY fp.paid_at DESC')->fetchAll();
                }
                return [
                    'title' => 'Fee Management',
                    'structures' => $pdo->query('SELECT fs.*, c.title_en AS course_title FROM fee_structures fs LEFT JOIN courses c ON c.id = fs.course_id')->fetchAll(),
                    'payments' => $payments,
                    'students' => $pdo->query('SELECT id, registration_no, full_name FROM students ORDER BY full_name ASC')->fetchAll(),
                ];

            case 'ngo':
                return [
                    'title' => 'NGO & Social Welfare',
                    'projects' => $pdo->query('SELECT * FROM ngo_projects ORDER BY id ASC')->fetchAll(),
                    'activities' => $pdo->query('SELECT a.*, p.title_en AS project_title FROM ngo_activities a INNER JOIN ngo_projects p ON p.id = a.project_id ORDER BY a.activity_date DESC')->fetchAll(),
                    'beneficiaries' => Permissions::can($pdo, (int) $user['role_id'], 'ngo.manage')
                        ? $pdo->query('SELECT b.*, p.title_en AS project_title FROM ngo_beneficiaries b INNER JOIN ngo_projects p ON p.id = b.project_id')->fetchAll()
                        : [],
                ];

            case 'volunteers':
                if ($slug === 'volunteer') {
                    $volStmt = $pdo->prepare('SELECT * FROM volunteers WHERE user_id = ? OR LOWER(email) = LOWER(?) ORDER BY id DESC');
                    $volStmt->execute([$uid, $email]);
                    $vols = $volStmt->fetchAll();

                    $assStmt = $pdo->prepare('SELECT va.*, v.full_name, p.title_en AS project_title FROM volunteer_assignments va INNER JOIN volunteers v ON v.id = va.volunteer_id INNER JOIN ngo_projects p ON p.id = va.project_id WHERE v.user_id = ? OR LOWER(v.email) = LOWER(?)');
                    $assStmt->execute([$uid, $email]);
                    $assigns = $assStmt->fetchAll();

                    return [
                        'title' => 'Volunteer Workspace',
                        'applications' => [],
                        'volunteers' => $vols,
                        'assignments' => $assigns,
                    ];
                }
                return [
                    'title' => 'Volunteer Management',
                    'applications' => $pdo->query('SELECT * FROM volunteer_applications ORDER BY submitted_at DESC')->fetchAll(),
                    'volunteers' => $pdo->query('SELECT * FROM volunteers ORDER BY id DESC')->fetchAll(),
                    'assignments' => $pdo->query('SELECT va.*, v.full_name, p.title_en AS project_title FROM volunteer_assignments va INNER JOIN volunteers v ON v.id = va.volunteer_id INNER JOIN ngo_projects p ON p.id = va.project_id')->fetchAll(),
                ];

            case 'research':
                if ($slug === 'researcher') {
                    $resSubStmt = $pdo->prepare('SELECT * FROM research_submissions WHERE user_id = ? OR LOWER(author_email) = LOWER(?) ORDER BY submitted_at DESC');
                    $resSubStmt->execute([$uid, $email]);
                    $subs = $resSubStmt->fetchAll();
                } else {
                    $subs = $pdo->query('SELECT * FROM research_submissions ORDER BY submitted_at DESC')->fetchAll();
                }
                return [
                    'title' => 'Research & Publications',
                    'submissions' => $subs,
                ];

            case 'events':
                return [
                    'title' => 'Events, FDPs & Training',
                    'events' => $pdo->query('SELECT * FROM events ORDER BY event_date ASC')->fetchAll(),
                    'registrations' => $pdo->query('SELECT er.*, e.title_en AS event_title FROM event_registrations er INNER JOIN events e ON e.id = er.event_id ORDER BY er.registered_at DESC')->fetchAll(),
                ];

            case 'awards':
                return [
                    'title' => 'Awards & Fellowships',
                    'categories' => $pdo->query('SELECT * FROM award_categories ORDER BY id ASC')->fetchAll(),
                    'nominations' => $pdo->query('SELECT an.*, ac.title_en AS category_title FROM award_nominations an INNER JOIN award_categories ac ON ac.id = an.category_id ORDER BY an.created_at DESC')->fetchAll(),
                ];

            case 'documents':
                $docSql = 'SELECT * FROM documents';
                if (in_array($slug, ['student', 'donor', 'volunteer', 'researcher'], true)) {
                    $stmt = $pdo->prepare($docSql . ' WHERE user_id = ? OR holder_name = ? ORDER BY issued_at DESC');
                    $stmt->execute([$uid, $user['name']]);
                    $docs = $stmt->fetchAll();
                } else {
                    $docs = $pdo->query($docSql . ' ORDER BY issued_at DESC')->fetchAll();
                }
                return [
                    'title' => 'Document & Certificate Studio',
                    'documents' => $docs,
                    'templates' => $pdo->query('SELECT * FROM document_templates')->fetchAll(),
                    'students' => $pdo->query('SELECT id, registration_no, full_name FROM students ORDER BY full_name ASC')->fetchAll(),
                ];

            case 'donations':
                if ($slug === 'donor') {
                    $stmt = $pdo->prepare('SELECT d.*, c.title_en AS campaign_title FROM donations d LEFT JOIN donation_campaigns c ON c.id = d.campaign_id WHERE d.donor_user_id = ? OR LOWER(d.donor_email) = LOWER(?) ORDER BY d.donated_at DESC');
                    $stmt->execute([$uid, $email]);
                    $dons = $stmt->fetchAll();
                } else {
                    $dons = $pdo->query('SELECT d.*, c.title_en AS campaign_title FROM donations d LEFT JOIN donation_campaigns c ON c.id = d.campaign_id ORDER BY d.donated_at DESC')->fetchAll();
                }
                return [
                    'title' => 'Donations & Receipts',
                    'campaigns' => $pdo->query('SELECT * FROM donation_campaigns')->fetchAll(),
                    'donations' => $dons,
                ];

            case 'finance':
                return [
                    'title' => 'Finance & Accounts',
                    'transactions' => $pdo->query('SELECT ft.*, p.title_en AS project_title FROM finance_transactions ft LEFT JOIN ngo_projects p ON p.id = ft.project_id ORDER BY ft.txn_date DESC')->fetchAll(),
                ];

            case 'pricing':
                $allCourses = PricingService::courseCatalog($pdo, false);
                $cats = [];
                foreach ($allCourses as $cr) {
                    $cats[$cr['category_en']] = true;
                }
                return [
                    'title' => 'Dynamic Course, Program & Certification Pricing',
                    'courses' => $allCourses,
                    'programs' => PricingService::programCatalog($pdo, false),
                    'promotions' => PricingService::allPromotions($pdo),
                    'departments' => $pdo->query('SELECT id, name_en FROM departments ORDER BY sort_order ASC')->fetchAll(),
                    'categories' => array_keys($cats),
                ];

            case 'cms':
                $filterType = (string) ($_GET['type'] ?? 'ALL');
                $filterStatus = (string) ($_GET['status'] ?? 'ALL');
                $searchQ = trim((string) ($_GET['q'] ?? ''));
                return [
                    'title' => 'Dynamic Website CMS & Builder',
                    'posts' => CmsRepository::adminPosts($pdo, $filterType, $filterStatus, $searchQ),
                    'filterType' => $filterType,
                    'filterStatus' => $filterStatus,
                    'searchQ' => $searchQ,
                    'pages' => $pdo->query('SELECT * FROM cms_pages WHERE deleted_at IS NULL ORDER BY id ASC')->fetchAll(),
                    'sections' => CmsRepository::pageSections($pdo, 'home', false),
                    'nav_items' => CmsRepository::allNavigationItems($pdo),
                    'media' => CmsRepository::mediaList($pdo),
                    'settings' => CmsRepository::settingsMap($pdo),
                    'revisions' => $pdo->query('SELECT r.*, u.name AS actor_name FROM content_revisions r LEFT JOIN users u ON u.id = r.changed_by ORDER BY r.id DESC LIMIT 20')->fetchAll(),
                    'canApprove' => Permissions::can($pdo, (int) $user['role_id'], 'cms.approve'),
                ];

            case 'reports':
                return [
                    'title' => 'Reports & Analytics',
                    'summary' => [
                        'Students' => (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(),
                        'Admissions' => (int) $pdo->query('SELECT COUNT(*) FROM admission_applications')->fetchColumn(),
                        'Courses' => (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn(),
                        'Fee Collected (INR)' => (float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM fee_payments WHERE status="paid"')->fetchColumn(),
                        'Donations (INR)' => (float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM donations WHERE status="completed"')->fetchColumn(),
                        'NGO Projects' => (int) $pdo->query('SELECT COUNT(*) FROM ngo_projects')->fetchColumn(),
                        'Volunteers' => (int) $pdo->query('SELECT COUNT(*) FROM volunteers')->fetchColumn(),
                        'Research Papers' => (int) $pdo->query('SELECT COUNT(*) FROM research_submissions')->fetchColumn(),
                        'Issued Certificates' => (int) $pdo->query('SELECT COUNT(*) FROM documents WHERE status="issued"')->fetchColumn(),
                    ],
                ];

            case 'admin':
                $filterUserStatus = (string) ($_GET['ustatus'] ?? 'ALL');
                $filterUserRole = (string) ($_GET['urole'] ?? 'ALL');
                $searchUser = trim((string) ($_GET['uq'] ?? ''));

                $userWhere = ['1=1'];
                $userParams = [];
                if ($filterUserStatus !== 'ALL' && in_array($filterUserStatus, AuthWorkflowService::ALLOWED_STATES, true)) {
                    $userWhere[] = 'u.status = ?';
                    $userParams[] = $filterUserStatus;
                }
                if ($filterUserRole !== 'ALL' && ctype_digit($filterUserRole)) {
                    $userWhere[] = '(u.role_id = ? OR EXISTS (SELECT 1 FROM user_roles ur WHERE ur.user_id = u.id AND ur.role_id = ? AND ur.active = 1))';
                    $userParams[] = (int) $filterUserRole;
                    $userParams[] = (int) $filterUserRole;
                }
                if ($searchUser !== '') {
                    $userWhere[] = '(u.name LIKE ? OR u.email LIKE ? OR u.username LIKE ?)';
                    $like = '%' . $searchUser . '%';
                    $userParams[] = $like;
                    $userParams[] = $like;
                    $userParams[] = $like;
                }

                $uStmt = $pdo->prepare(
                    'SELECT u.*, r.display_name_en AS role_name, d.name_en AS dept_name, i.name_en AS inst_name,
                            GROUP_CONCAT(DISTINCT ur2.role_id) AS assigned_role_ids,
                            GROUP_CONCAT(DISTINCT r2.display_name_en ORDER BY ur2.is_primary DESC, r2.sort_order ASC SEPARATOR ", ") AS assigned_role_names
                     FROM users u
                     INNER JOIN roles r ON r.id = u.role_id
                     LEFT JOIN departments d ON d.id = u.department_id
                     LEFT JOIN institutions i ON i.id = u.institution_id
                     LEFT JOIN user_roles ur2 ON ur2.user_id = u.id AND ur2.active = 1
                     LEFT JOIN roles r2 ON r2.id = ur2.role_id
                     WHERE ' . implode(' AND ', $userWhere) . '
                     GROUP BY u.id
                     ORDER BY u.id ASC'
                );
                $uStmt->execute($userParams);

                $regApps = $pdo->query(
                    'SELECT ra.*, u.name AS applicant_name, u.email AS applicant_email, u.phone AS applicant_phone,
                            u.status AS user_status, u.email_verified_at,
                            d.name_en AS dept_name, i.name_en AS inst_name, c.title_en AS course_title
                     FROM registration_applications ra
                     INNER JOIN users u ON u.id = ra.user_id
                     LEFT JOIN departments d ON d.id = ra.department_id
                     LEFT JOIN institutions i ON i.id = ra.institution_id
                     LEFT JOIN courses c ON c.id = ra.course_id
                     ORDER BY FIELD(ra.status, "pending_approval", "pending_verification", "approved", "rejected"), ra.created_at DESC'
                )->fetchAll();

                return [
                    'title' => 'System Administration & Governance',
                    'users' => $uStmt->fetchAll(),
                    'filterUserStatus' => $filterUserStatus,
                    'filterUserRole' => $filterUserRole,
                    'searchUser' => $searchUser,
                    'reg_applications' => $regApps,
                    'roles' => $pdo->query('SELECT * FROM roles ORDER BY sort_order ASC')->fetchAll(),
                    'departments' => $pdo->query('SELECT id, name_en FROM departments ORDER BY name_en ASC')->fetchAll(),
                    'institutions' => $pdo->query('SELECT id, name_en FROM institutions ORDER BY name_en ASC')->fetchAll(),
                    'permissions' => $pdo->query('SELECT * FROM permissions ORDER BY code ASC')->fetchAll(),
                    'approvals' => $pdo->query('SELECT * FROM approvals ORDER BY created_at DESC')->fetchAll(),
                    'audit_logs' => $pdo->query('SELECT a.*, u.name AS actor_name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.created_at DESC LIMIT 40')->fetchAll(),
                    'security_logs' => $pdo->query('SELECT * FROM security_logs ORDER BY created_at DESC LIMIT 40')->fetchAll(),
                    'settings' => $pdo->query('SELECT * FROM org_settings')->fetchAll(),
                ];
        }

        return ['title' => ucfirst($module)];
    }
}

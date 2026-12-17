<?php

declare(strict_types=1);

namespace Yserf\Services;

use PDO;

final class DashboardService
{
    public static function build(PDO $pdo, array $user): array
    {
        $slug = (string) ($user['role_slug'] ?? 'public_user');
        $deptId = $user['department_id'] ?? null;
        $userId = (int) $user['id'];
        $email = (string) $user['email'];

        $tasksStmt = $pdo->prepare(
            'SELECT id, title, module, priority, due_date, status, action_url
             FROM user_tasks
             WHERE (user_id = ? OR role_slug = ?)
             ORDER BY FIELD(status, "pending", "in_progress", "completed"), created_at DESC
             LIMIT 6'
        );
        $tasksStmt->execute([$userId, $slug]);
        $tasks = $tasksStmt->fetchAll();

        $isAuditGlobal = in_array($slug, ['super_admin', 'founder_trustee', 'board_trustee'], true);
        if ($isAuditGlobal) {
            $activityStmt = $pdo->query(
                'SELECT a.action, a.entity_type, a.reason, a.created_at, u.name AS actor_name
                 FROM audit_logs a
                 LEFT JOIN users u ON u.id = a.user_id
                 ORDER BY a.created_at DESC
                 LIMIT 8'
            );
            $recentActivity = $activityStmt->fetchAll();
        } else {
            $activityStmt = $pdo->prepare(
                'SELECT a.action, a.entity_type, a.reason, a.created_at, u.name AS actor_name
                 FROM audit_logs a
                 LEFT JOIN users u ON u.id = a.user_id
                 WHERE a.user_id = ?
                 ORDER BY a.created_at DESC
                 LIMIT 8'
            );
            $activityStmt->execute([$userId]);
            $recentActivity = $activityStmt->fetchAll();
        }

        $stats = [];
        $quickActions = [];
        $charts = ['labels' => [], 'values' => [], 'title' => 'Overview'];
        $roleContext = '';

        switch ($slug) {
            case 'super_admin':
                $roleContext = 'Complete Institutional & ERP System Overview';
                $stats = [
                    self::kpi('Students', (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(), 'bi-people-fill', 'navy', 'portal.php?module=academic&section=students'),
                    self::kpi('Applications', (int) $pdo->query('SELECT COUNT(*) FROM admission_applications')->fetchColumn(), 'bi-file-earmark-text', 'saffron', 'portal.php?module=academic&section=applications'),
                    self::kpi('Courses', (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn(), 'bi-book', 'green', 'portal.php?module=academic&section=courses'),
                    self::kpi('Departments', (int) $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn(), 'bi-diagram-3', 'gold', 'portal.php?module=organisation&section=departments'),
                    self::kpi('Volunteers', (int) $pdo->query('SELECT COUNT(*) FROM volunteers')->fetchColumn(), 'bi-person-hearts', 'green', 'portal.php?module=volunteers&section=directory'),
                    self::kpi('NGO Projects', (int) $pdo->query('SELECT COUNT(*) FROM ngo_projects')->fetchColumn(), 'bi-kanban', 'navy', 'portal.php?module=ngo&section=projects'),
                    self::kpi('Research Papers', (int) $pdo->query('SELECT COUNT(*) FROM research_submissions')->fetchColumn(), 'bi-journal-richtext', 'navy', 'portal.php?module=research&section=submissions'),
                    self::kpi('Events & FDPs', (int) $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn(), 'bi-calendar-event', 'saffron', 'portal.php?module=events&section=fdp'),
                    self::kpi('Certificates Issued', (int) $pdo->query('SELECT COUNT(*) FROM documents WHERE status = "issued"')->fetchColumn(), 'bi-patch-check-fill', 'gold', 'portal.php?module=documents&section=issued'),
                    self::kpi('Donations (INR)', '₹' . number_format((float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM donations WHERE status="completed"')->fetchColumn()), 'bi-gift', 'green', 'portal.php?module=donations&section=list'),
                    self::kpi('Pending Approvals', (int) $pdo->query('SELECT COUNT(*) FROM approvals WHERE status = "pending"')->fetchColumn(), 'bi-check2-square', 'saffron', 'portal.php?module=admin&section=approvals'),
                    self::kpi('Active Users', (int) $pdo->query('SELECT COUNT(*) FROM users WHERE status = "active"')->fetchColumn(), 'bi-person-gear', 'navy', 'portal.php?module=admin&section=users'),
                ];
                $quickActions = [
                    ['label' => 'Manage Users & Roles', 'href' => 'portal.php?module=admin&section=users', 'icon' => 'bi-person-gear'],
                    ['label' => 'Pending Approvals', 'href' => 'portal.php?module=admin&section=approvals', 'icon' => 'bi-check2-square'],
                    ['label' => 'Document Studio', 'href' => 'portal.php?module=documents&section=generate', 'icon' => 'bi-printer'],
                    ['label' => 'Security Logs', 'href' => 'portal.php?module=admin&section=security-logs', 'icon' => 'bi-shield-lock'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            case 'founder_trustee':
            case 'board_trustee':
                $roleContext = $slug === 'founder_trustee'
                    ? 'Executive Governance, Strategic Programme Impact & Key Approvals'
                    : 'Board of Trustees Governance, Resolutions & Approved Reports';
                $stats = [
                    self::kpi('Active Programmes', (int) $pdo->query('SELECT COUNT(*) FROM courses WHERE status="published"')->fetchColumn(), 'bi-book', 'navy', 'portal.php?module=academic&section=courses'),
                    self::kpi('NGO Projects', (int) $pdo->query('SELECT COUNT(*) FROM ngo_projects')->fetchColumn(), 'bi-heart-pulse', 'green', 'portal.php?module=ngo&section=projects'),
                    self::kpi('Beneficiaries Reached', (int) $pdo->query('SELECT COALESCE(SUM(beneficiaries_reached),0) FROM ngo_projects')->fetchColumn(), 'bi-people', 'gold', 'portal.php?module=ngo&section=impact'),
                    self::kpi('Board Resolutions', (int) $pdo->query('SELECT COUNT(*) FROM board_resolutions')->fetchColumn(), 'bi-shield-check', 'navy', 'portal.php?module=organisation&section=profile'),
                    self::kpi('Donations Raised', '₹' . number_format((float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM donations WHERE status="completed"')->fetchColumn()), 'bi-currency-rupee', 'green', 'portal.php?module=donations&section=reports'),
                    self::kpi('Governance Approvals', (int) $pdo->query('SELECT COUNT(*) FROM approvals WHERE status="pending"')->fetchColumn(), 'bi-check2-square', 'saffron', 'portal.php?module=admin&section=approvals'),
                ];
                $quickActions = [
                    ['label' => 'Review Approvals', 'href' => 'portal.php?module=admin&section=approvals', 'icon' => 'bi-check2-square'],
                    ['label' => 'Impact Reports', 'href' => 'portal.php?module=ngo&section=impact', 'icon' => 'bi-graph-up-arrow'],
                    ['label' => 'Financial Reports', 'href' => 'portal.php?module=finance&section=reports', 'icon' => 'bi-bar-chart-line'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            case 'department_head':
            case 'institution_head':
                $roleContext = $slug === 'department_head' ? 'Departmental Academic & Approval Scope' : 'Institutional Wing Administration & Programme Oversight';
                $deptFilter = $deptId ? (int) $deptId : 1;
                $cStmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE department_id = ?');
                $cStmt->execute([$deptFilter]);
                $sStmt = $pdo->prepare('SELECT COUNT(*) FROM students WHERE department_id = ?');
                $sStmt->execute([$deptFilter]);
                $stats = [
                    self::kpi('Department Courses', (int) $cStmt->fetchColumn(), 'bi-book', 'navy', 'portal.php?module=academic&section=courses'),
                    self::kpi('Department Students', (int) $sStmt->fetchColumn(), 'bi-people', 'green', 'portal.php?module=academic&section=students'),
                    self::kpi('Active Batches', (int) $pdo->query('SELECT COUNT(*) FROM batches')->fetchColumn(), 'bi-collection', 'gold', 'portal.php?module=academic&section=batches'),
                    self::kpi('Dept. Approvals', (int) $pdo->query('SELECT COUNT(*) FROM approvals WHERE status="pending"')->fetchColumn(), 'bi-check-square', 'saffron', 'portal.php?module=admin&section=approvals'),
                ];
                $quickActions = [
                    ['label' => 'Department Courses', 'href' => 'portal.php?module=academic&section=courses', 'icon' => 'bi-book'],
                    ['label' => 'Students & Batches', 'href' => 'portal.php?module=academic&section=students', 'icon' => 'bi-people'],
                    ['label' => 'Department Reports', 'href' => 'portal.php?module=reports&section=academic', 'icon' => 'bi-file-spreadsheet'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            case 'faculty':
                $roleContext = 'Assigned Courses, Batches, Student Attendance & Assessments';
                $stats = [
                    self::kpi('Assigned Courses', (int) $pdo->query('SELECT COUNT(*) FROM courses WHERE status="published"')->fetchColumn(), 'bi-book', 'navy', 'portal.php?module=academic&section=courses'),
                    self::kpi('Active Batches', (int) $pdo->query('SELECT COUNT(*) FROM batches')->fetchColumn(), 'bi-collection', 'gold', 'portal.php?module=academic&section=batches'),
                    self::kpi('Enrolled Students', (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(), 'bi-people', 'green', 'portal.php?module=academic&section=students'),
                    self::kpi('Assessments', (int) $pdo->query('SELECT COUNT(*) FROM assessments')->fetchColumn(), 'bi-clipboard2-data', 'saffron', 'portal.php?module=academic&section=assessments'),
                ];
                $quickActions = [
                    ['label' => 'Mark Attendance', 'href' => 'portal.php?module=academic&section=attendance', 'icon' => 'bi-calendar-check'],
                    ['label' => 'Enter Marks & Results', 'href' => 'portal.php?module=academic&section=results', 'icon' => 'bi-award'],
                    ['label' => 'FDP & Seminars', 'href' => 'portal.php?module=events&section=fdp', 'icon' => 'bi-easel'],
                ];
                $charts = ['title' => 'Student Performance Snapshot', 'labels' => ['Theory', 'Practical Lab', 'Field Project'], 'values' => [88, 92, 90]];
                break;

            case 'office_staff':
                $roleContext = 'Admissions Operations, Student Records, Documents & Enquiries';
                $stats = [
                    self::kpi('Applications', (int) $pdo->query('SELECT COUNT(*) FROM admission_applications')->fetchColumn(), 'bi-file-earmark-text', 'navy', 'portal.php?module=academic&section=applications'),
                    self::kpi('Registered Students', (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(), 'bi-people', 'green', 'portal.php?module=academic&section=students'),
                    self::kpi('Open Enquiries', (int) $pdo->query('SELECT COUNT(*) FROM contact_enquiries WHERE status="open"')->fetchColumn(), 'bi-envelope-open', 'saffron', 'portal.php?module=overview&section=activity'),
                    self::kpi('Issued Documents', (int) $pdo->query('SELECT COUNT(*) FROM documents WHERE status="issued"')->fetchColumn(), 'bi-patch-check', 'gold', 'portal.php?module=documents&section=issued'),
                ];
                $quickActions = [
                    ['label' => 'Review Admissions', 'href' => 'portal.php?module=academic&section=applications', 'icon' => 'bi-file-earmark-text'],
                    ['label' => 'Issue Documents', 'href' => 'portal.php?module=documents&section=generate', 'icon' => 'bi-printer'],
                    ['label' => 'Manage Events', 'href' => 'portal.php?module=events&section=registrations', 'icon' => 'bi-calendar-event'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            case 'accounts':
                $roleContext = 'Fee Collection, 80G Donations, Expenses & Reconciliation';
                $feeSum = (float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM fee_payments WHERE status="paid"')->fetchColumn();
                $donSum = (float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM donations WHERE status="completed"')->fetchColumn();
                $expSum = (float) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM finance_transactions WHERE txn_type="expense" AND approval_status="approved"')->fetchColumn();
                $stats = [
                    self::kpi('Fee Collected', '₹' . number_format($feeSum), 'bi-cash-coin', 'green', 'portal.php?module=fees&section=collection'),
                    self::kpi('Donations (80G)', '₹' . number_format($donSum), 'bi-gift', 'gold', 'portal.php?module=donations&section=list'),
                    self::kpi('Approved Expenses', '₹' . number_format($expSum), 'bi-graph-down', 'saffron', 'portal.php?module=finance&section=expenses'),
                    self::kpi('Pending Finance Approvals', (int) $pdo->query('SELECT COUNT(*) FROM finance_transactions WHERE approval_status="pending"')->fetchColumn(), 'bi-check2-circle', 'navy', 'portal.php?module=finance&section=approvals'),
                ];
                $quickActions = [
                    ['label' => 'Record Fee Collection', 'href' => 'portal.php?module=fees&section=collection', 'icon' => 'bi-cash-coin'],
                    ['label' => 'Reconciliation', 'href' => 'portal.php?module=fees&section=reconciliation', 'icon' => 'bi-check-all'],
                    ['label' => 'Financial Reports', 'href' => 'portal.php?module=finance&section=reports', 'icon' => 'bi-bar-chart-line'],
                ];
                $charts = ['title' => 'Financial Inflow vs Approved Expenditure (INR)', 'labels' => ['Fee Collection', 'Donations', 'Approved Expenses'], 'values' => [$feeSum, $donSum, $expSum]];
                break;

            case 'admission_coordinator':
                $roleContext = 'Admission Applications, Document Verification & Student Registration';
                $stats = [
                    self::kpi('Total Applications', (int) $pdo->query('SELECT COUNT(*) FROM admission_applications')->fetchColumn(), 'bi-inboxes', 'navy', 'portal.php?module=academic&section=applications'),
                    self::kpi('Pending Review', (int) $pdo->query('SELECT COUNT(*) FROM admission_applications WHERE status="submitted"')->fetchColumn(), 'bi-hourglass-split', 'saffron', 'portal.php?module=academic&section=applications'),
                    self::kpi('Registered Students', (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(), 'bi-person-check', 'green', 'portal.php?module=academic&section=students'),
                    self::kpi('Active Courses', (int) $pdo->query('SELECT COUNT(*) FROM courses WHERE status="published"')->fetchColumn(), 'bi-book', 'gold', 'portal.php?module=academic&section=courses'),
                ];
                $quickActions = [
                    ['label' => 'Process Applications', 'href' => 'portal.php?module=academic&section=applications', 'icon' => 'bi-file-earmark-text'],
                    ['label' => 'Register Student', 'href' => 'portal.php?module=academic&section=admissions', 'icon' => 'bi-person-plus'],
                    ['label' => 'Admission Reports', 'href' => 'portal.php?module=reports&section=admissions', 'icon' => 'bi-file-spreadsheet'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            case 'student':
                $roleContext = 'My Enrolments, Attendance, Results, Fee Receipts & Verified Credentials';
                $stuStmt = $pdo->prepare('SELECT * FROM students WHERE user_id = ? OR LOWER(email) = LOWER(?) LIMIT 1');
                $stuStmt->execute([$userId, $email]);
                $student = $stuStmt->fetch();
                $stuId = $student ? (int) $student['id'] : 0;

                $attStmt = $pdo->prepare('SELECT COUNT(*) FROM attendance_records WHERE student_id = ? AND status = "present"');
                $attStmt->execute([$stuId]);
                $attCount = (int) $attStmt->fetchColumn();

                $resStmt = $pdo->prepare('SELECT percentage, grade FROM results WHERE student_id = ? ORDER BY id DESC LIMIT 1');
                $resStmt->execute([$stuId]);
                $latestRes = $resStmt->fetch();

                $docStmt = $pdo->prepare('SELECT COUNT(*) FROM documents WHERE student_id = ? OR user_id = ?');
                $docStmt->execute([$stuId, $userId]);

                $stats = [
                    self::kpi('Registration No.', $student ? $student['registration_no'] : 'Pending', 'bi-person-vcard', 'navy', 'portal.php?module=documents&section=id-cards'),
                    self::kpi('Attendance Marked', $attCount . ' Days', 'bi-calendar-check', 'green', 'portal.php?module=academic&section=attendance'),
                    self::kpi('Latest Result', $latestRes ? ($latestRes['percentage'] . '% (' . $latestRes['grade'] . ')') : 'Awaiting', 'bi-award', 'gold', 'portal.php?module=academic&section=results'),
                    self::kpi('My Documents', (int) $docStmt->fetchColumn(), 'bi-patch-check', 'saffron', 'portal.php?module=documents&section=certificates'),
                ];
                $quickActions = [
                    ['label' => 'View My ID Card', 'href' => 'portal.php?module=documents&section=id-cards', 'icon' => 'bi-person-vcard'],
                    ['label' => 'My Results & Marksheet', 'href' => 'portal.php?module=academic&section=results', 'icon' => 'bi-award'],
                    ['label' => 'Fee Receipts', 'href' => 'portal.php?module=fees&section=receipts', 'icon' => 'bi-receipt'],
                ];
                $charts = ['title' => 'Academic Progress', 'labels' => ['Attendance', 'Latest Score'], 'values' => [$attCount > 0 ? 94 : 0, $latestRes ? (float) $latestRes['percentage'] : 0]];
                break;

            case 'volunteer':
                $roleContext = 'Volunteer Assignments, Field Projects, Hours & Certificates';
                $stats = [
                    self::kpi('Active NGO Projects', (int) $pdo->query('SELECT COUNT(*) FROM ngo_projects WHERE status="active"')->fetchColumn(), 'bi-kanban', 'green', 'portal.php?module=ngo&section=projects'),
                    self::kpi('Volunteer Applications', (int) $pdo->query('SELECT COUNT(*) FROM volunteer_applications')->fetchColumn(), 'bi-inboxes', 'navy', 'portal.php?module=volunteers&section=applications'),
                    self::kpi('Active Volunteers', (int) $pdo->query('SELECT COUNT(*) FROM volunteers WHERE status="active"')->fetchColumn(), 'bi-person-hearts', 'gold', 'portal.php?module=volunteers&section=directory'),
                    self::kpi('Field Activities', (int) $pdo->query('SELECT COUNT(*) FROM ngo_activities')->fetchColumn(), 'bi-activity', 'saffron', 'portal.php?module=ngo&section=activities'),
                ];
                $quickActions = [
                    ['label' => 'My Assignments', 'href' => 'portal.php?module=volunteers&section=assignments', 'icon' => 'bi-briefcase'],
                    ['label' => 'Field Reports', 'href' => 'portal.php?module=ngo&section=field-reports', 'icon' => 'bi-geo-alt'],
                    ['label' => 'Volunteer ID & Cert', 'href' => 'portal.php?module=volunteers&section=certificates', 'icon' => 'bi-patch-check'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            case 'researcher':
                $roleContext = 'Research Submissions, Peer Reviews, Publications & Events';
                $mySubs = $pdo->prepare('SELECT COUNT(*) FROM research_submissions WHERE user_id = ? OR authors LIKE ?');
                $mySubs->execute([$userId, '%' . $user['name'] . '%']);
                $stats = [
                    self::kpi('My Submissions', (int) $mySubs->fetchColumn(), 'bi-upload', 'navy', 'portal.php?module=research&section=submissions'),
                    self::kpi('Published Papers', (int) $pdo->query('SELECT COUNT(*) FROM research_submissions WHERE status="published"')->fetchColumn(), 'bi-journals', 'green', 'portal.php?module=research&section=publications'),
                    self::kpi('Open FDPs & Seminars', (int) $pdo->query('SELECT COUNT(*) FROM events WHERE status="open"')->fetchColumn(), 'bi-calendar-event', 'gold', 'portal.php?module=events&section=fdp'),
                    self::kpi('Publication Certs', (int) $pdo->query('SELECT COUNT(*) FROM documents WHERE document_type LIKE "%Publication%"')->fetchColumn(), 'bi-patch-check', 'saffron', 'portal.php?module=documents&section=certificates'),
                ];
                $quickActions = [
                    ['label' => 'Submit Manuscript', 'href' => 'portal.php?module=research&section=submissions', 'icon' => 'bi-upload'],
                    ['label' => 'Thesis Repository', 'href' => 'portal.php?module=research&section=thesis', 'icon' => 'bi-archive'],
                    ['label' => 'Register for Conferences', 'href' => 'portal.php?module=events&section=conferences', 'icon' => 'bi-globe'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            case 'donor':
                $roleContext = 'My Donations, 80G Tax Receipts & Supported Campaigns';
                $myDon = $pdo->prepare('SELECT COUNT(*), COALESCE(SUM(amount),0) FROM donations WHERE donor_user_id = ? OR LOWER(donor_email) = LOWER(?)');
                $myDon->execute([$userId, $email]);
                $donRow = $myDon->fetch(\PDO::FETCH_NUM) ?: [0, 0];
                $stats = [
                    self::kpi('My Donations Count', (int) $donRow[0], 'bi-gift', 'gold', 'portal.php?module=donations&section=list'),
                    self::kpi('Total Contributed', '₹' . number_format((float) $donRow[1]), 'bi-currency-rupee', 'green', 'portal.php?module=donations&section=receipts'),
                    self::kpi('Active Campaigns', (int) $pdo->query('SELECT COUNT(*) FROM donation_campaigns WHERE status="active"')->fetchColumn(), 'bi-megaphone', 'navy', 'portal.php?module=donations&section=campaigns'),
                    self::kpi('80G Receipts', (int) $donRow[0], 'bi-receipt', 'saffron', 'portal.php?module=donations&section=receipts'),
                ];
                $quickActions = [
                    ['label' => 'Download 80G Receipts', 'href' => 'portal.php?module=donations&section=receipts', 'icon' => 'bi-receipt'],
                    ['label' => 'Explore Campaigns', 'href' => 'portal.php?module=donations&section=campaigns', 'icon' => 'bi-megaphone'],
                ];
                $charts = ['title' => 'Campaign Funding Overview (INR)', 'labels' => ['Scholarships', 'Rural Labs', 'Community Health'], 'values' => [25000, 75000, 15000]];
                break;

            case 'public_user':
                $roleContext = 'Community Member Workspace — Courses, Events & Certificate Verification';
                $stats = [
                    self::kpi('Published Courses', (int) $pdo->query('SELECT COUNT(*) FROM courses WHERE status="published"')->fetchColumn(), 'bi-book', 'navy', 'index.php?page=programs#sec-course-catalog'),
                    self::kpi('Upcoming Events', (int) $pdo->query('SELECT COUNT(*) FROM events WHERE status="open"')->fetchColumn(), 'bi-calendar-event', 'saffron', 'index.php?page=programs#sec-events'),
                    self::kpi('NGO Projects', (int) $pdo->query('SELECT COUNT(*) FROM ngo_projects WHERE status="active"')->fetchColumn(), 'bi-heart-pulse', 'green', 'index.php?page=impact#sec-impact-areas'),
                    self::kpi('Departments', (int) $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn(), 'bi-diagram-3', 'gold', 'index.php?page=works#sec-departments'),
                ];
                $quickActions = [
                    ['label' => 'Browse Course Catalogue', 'href' => 'index.php?page=programs#sec-course-catalog', 'icon' => 'bi-book'],
                    ['label' => 'Verify a Certificate', 'href' => 'index.php?page=impact#sec-verify', 'icon' => 'bi-patch-check'],
                    ['label' => 'Apply for Volunteering', 'href' => 'index.php?page=impact#sec-volunteer', 'icon' => 'bi-person-hearts'],
                    ['label' => 'Submit Admission Enquiry', 'href' => 'index.php?page=programs#sec-admissions', 'icon' => 'bi-pencil-square'],
                ];
                $charts = self::moduleSummaryChart($pdo);
                break;

            default:
                $roleContext = 'YSERF Public & Portal Overview';
                $stats = [
                    self::kpi('Published Courses', (int) $pdo->query('SELECT COUNT(*) FROM courses WHERE status="published"')->fetchColumn(), 'bi-book', 'navy', 'index.php#courses'),
                    self::kpi('Departments', (int) $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn(), 'bi-diagram-3', 'green', 'index.php#departments'),
                ];
                break;
        }

        return [
            'role_context' => $roleContext,
            'stats' => $stats,
            'tasks' => $tasks,
            'recent_activity' => $recentActivity,
            'quick_actions' => $quickActions,
            'chart' => $charts,
        ];
    }

    private static function kpi(string $label, int|string $value, string $icon, string $tone, string $href): array
    {
        return compact('label', 'value', 'icon', 'tone', 'href');
    }

    private static function moduleSummaryChart(PDO $pdo): array
    {
        return [
            'title' => 'Live Institutional Database Records',
            'labels' => ['Courses', 'Students', 'NGO Projects', 'Research', 'Events', 'Certificates'],
            'values' => [
                (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn(),
                (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(),
                (int) $pdo->query('SELECT COUNT(*) FROM ngo_projects')->fetchColumn(),
                (int) $pdo->query('SELECT COUNT(*) FROM research_submissions')->fetchColumn(),
                (int) $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn(),
                (int) $pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn(),
            ],
        ];
    }
}

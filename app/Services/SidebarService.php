<?php

declare(strict_types=1);

namespace Yserf\Services;

use PDO;
use Yserf\Permissions;

final class SidebarService
{
    public static function groups(): array
    {
        return [
            [
                'key' => 'overview',
                'label_en' => 'Overview',
                'label_hi' => 'अवलोकन',
                'icon' => 'bi-grid-1x2-fill',
                'items' => [
                    ['module' => 'dashboard', 'section' => 'home', 'label_en' => 'Dashboard', 'label_hi' => 'डैशबोर्ड', 'icon' => 'bi-speedometer2', 'perm' => 'dashboard.view'],
                    ['module' => 'overview', 'section' => 'tasks', 'label_en' => 'My Tasks', 'label_hi' => 'मेरे कार्य', 'icon' => 'bi-check2-square', 'perm' => 'dashboard.view'],
                    ['module' => 'overview', 'section' => 'activity', 'label_en' => 'Recent Activity', 'label_hi' => 'हाल की गतिविधि', 'icon' => 'bi-clock-history', 'perm' => 'dashboard.view'],
                ],
            ],
            [
                'key' => 'organisation_mgmt',
                'label_en' => 'Organisation Management',
                'label_hi' => 'संगठन प्रबंधन',
                'icon' => 'bi-building',
                'items' => [
                    ['module' => 'organisation', 'section' => 'profile', 'label_en' => 'Organisation Profile', 'label_hi' => 'संस्था प्रोफ़ाइल', 'icon' => 'bi-bank', 'perm' => 'org.view'],
                    ['module' => 'organisation', 'section' => 'staff', 'label_en' => 'Staff Directory', 'label_hi' => 'स्टाफ निर्देशिका', 'icon' => 'bi-person-lines-fill', 'perm' => 'org.staff'],
                ],
            ],
            [
                'key' => 'depts_institutions',
                'label_en' => 'Departments & Institutions',
                'label_hi' => 'विभाग एवं संस्थान',
                'icon' => 'bi-diagram-3-fill',
                'items' => [
                    ['module' => 'organisation', 'section' => 'departments', 'label_en' => 'Departments (13)', 'label_hi' => 'विभाग (13)', 'icon' => 'bi-diagram-3', 'perm' => 'org.view'],
                    ['module' => 'organisation', 'section' => 'institutions', 'label_en' => 'Institutions & Wings', 'label_hi' => 'संस्थान एवं प्रकोष्ठ', 'icon' => 'bi-buildings', 'perm' => 'org.view'],
                ],
            ],
            [
                'key' => 'academic',
                'label_en' => 'Academic Management',
                'label_hi' => 'शैक्षणिक प्रबंधन',
                'icon' => 'bi-mortarboard',
                'items' => [
                    ['module' => 'academic', 'section' => 'courses', 'label_en' => 'Courses (73)', 'label_hi' => 'पाठ्यक्रम', 'icon' => 'bi-book', 'perm' => 'academic.view'],
                    ['module' => 'academic', 'section' => 'categories', 'label_en' => 'Categories', 'label_hi' => 'श्रेणियाँ', 'icon' => 'bi-tags', 'perm' => 'academic.view'],
                    ['module' => 'academic', 'section' => 'batches', 'label_en' => 'Batches', 'label_hi' => 'बैच', 'icon' => 'bi-collection', 'perm' => 'academic.batches'],
                    ['module' => 'academic', 'section' => 'faculty', 'label_en' => 'Faculty', 'label_hi' => 'संकाय', 'icon' => 'bi-person-workspace', 'perm' => 'academic.view'],
                ],
            ],
            [
                'key' => 'admission_erp',
                'label_en' => 'Admission & Student ERP',
                'label_hi' => 'प्रवेश एवं विद्यार्थी ईआरपी',
                'icon' => 'bi-person-vcard',
                'items' => [
                    ['module' => 'academic', 'section' => 'admissions', 'label_en' => 'Admissions', 'label_hi' => 'प्रवेश', 'icon' => 'bi-door-open', 'perm' => 'admission.view'],
                    ['module' => 'academic', 'section' => 'applications', 'label_en' => 'Applications', 'label_hi' => 'आवेदन', 'icon' => 'bi-file-earmark-text', 'perm' => 'admission.view'],
                    ['module' => 'academic', 'section' => 'students', 'label_en' => 'Students', 'label_hi' => 'विद्यार्थी', 'icon' => 'bi-people', 'perm' => 'student.view'],
                    ['module' => 'academic', 'section' => 'enrolments', 'label_en' => 'Enrolments', 'label_hi' => 'नामांकन', 'icon' => 'bi-person-check', 'perm' => 'student.view'],
                ],
            ],
            [
                'key' => 'attendance_assessment',
                'label_en' => 'Attendance & Assessment',
                'label_hi' => 'उपस्थिति एवं मूल्यांकन',
                'icon' => 'bi-clipboard2-check',
                'items' => [
                    ['module' => 'academic', 'section' => 'attendance', 'label_en' => 'Attendance', 'label_hi' => 'उपस्थिति', 'icon' => 'bi-calendar-check', 'perm' => 'attendance.view'],
                    ['module' => 'academic', 'section' => 'assessments', 'label_en' => 'Assessments', 'label_hi' => 'मूल्यांकन', 'icon' => 'bi-clipboard2-data', 'perm' => 'assessment.view'],
                    ['module' => 'academic', 'section' => 'results', 'label_en' => 'Results & Marksheets', 'label_hi' => 'परिणाम', 'icon' => 'bi-award', 'perm' => 'results.view'],
                ],
            ],
            [
                'key' => 'fees',
                'label_en' => 'Fee Management',
                'label_hi' => 'शुल्क प्रबंधन',
                'icon' => 'bi-receipt',
                'items' => [
                    ['module' => 'fees', 'section' => 'structures', 'label_en' => 'Fee Structures', 'label_hi' => 'शुल्क संरचना', 'icon' => 'bi-list-columns', 'perm' => 'fees.view'],
                    ['module' => 'fees', 'section' => 'collection', 'label_en' => 'Fee Collection', 'label_hi' => 'शुल्क संग्रहण', 'icon' => 'bi-cash-coin', 'perm' => 'fees.manage'],
                    ['module' => 'fees', 'section' => 'ledger', 'label_en' => 'Student Fee Ledger', 'label_hi' => 'विद्यार्थी खाता बही', 'icon' => 'bi-journal-text', 'perm' => 'fees.view'],
                    ['module' => 'fees', 'section' => 'payments', 'label_en' => 'Online Payments', 'label_hi' => 'ऑनलाइन भुगतान', 'icon' => 'bi-credit-card', 'perm' => 'fees.view'],
                    ['module' => 'fees', 'section' => 'receipts', 'label_en' => 'Receipts', 'label_hi' => 'रसीदें', 'icon' => 'bi-receipt-cutoff', 'perm' => 'fees.view'],
                    ['module' => 'fees', 'section' => 'concessions', 'label_en' => 'Concessions', 'label_hi' => 'रियायतें', 'icon' => 'bi-percent', 'perm' => 'fees.manage'],
                    ['module' => 'fees', 'section' => 'refunds', 'label_en' => 'Refunds', 'label_hi' => 'धनवापसी', 'icon' => 'bi-arrow-counterclockwise', 'perm' => 'fees.manage'],
                    ['module' => 'fees', 'section' => 'reconciliation', 'label_en' => 'Reconciliation', 'label_hi' => 'मिलान', 'icon' => 'bi-check-all', 'perm' => 'fees.manage'],
                ],
            ],
            [
                'key' => 'pricing',
                'label_en' => 'Pricing & Packages',
                'label_hi' => 'शुल्क एवं पैकेज प्रबंधन',
                'icon' => 'bi-tags',
                'items' => [
                    ['module' => 'pricing', 'section' => 'courses', 'label_en' => 'Course & Cert Pricing', 'label_hi' => 'कोर्स एवं प्रमाणपत्र शुल्क', 'icon' => 'bi-tag', 'perm' => 'fees.manage'],
                    ['module' => 'pricing', 'section' => 'programs', 'label_en' => 'Programs & Bundles', 'label_hi' => 'प्रोग्राम बंडल', 'icon' => 'bi-layers', 'perm' => 'fees.manage'],
                    ['module' => 'pricing', 'section' => 'promotions', 'label_en' => 'Discounts & Scholarships', 'label_hi' => 'छूट एवं छात्रवृत्ति', 'icon' => 'bi-percent', 'perm' => 'fees.manage'],
                ],
            ],
            [
                'key' => 'ngo',
                'label_en' => 'NGO Projects',
                'label_hi' => 'एनजीओ परियोजनाएँ',
                'icon' => 'bi-heart-pulse',
                'items' => [
                    ['module' => 'ngo', 'section' => 'projects', 'label_en' => 'Projects', 'label_hi' => 'परियोजनाएँ', 'icon' => 'bi-kanban', 'perm' => 'ngo.view'],
                    ['module' => 'ngo', 'section' => 'activities', 'label_en' => 'Activities', 'label_hi' => 'गतिविधियाँ', 'icon' => 'bi-activity', 'perm' => 'ngo.view'],
                    ['module' => 'ngo', 'section' => 'beneficiaries', 'label_en' => 'Beneficiaries', 'label_hi' => 'लाभार्थी', 'icon' => 'bi-people-fill', 'perm' => 'ngo.manage'],
                    ['module' => 'ngo', 'section' => 'field-reports', 'label_en' => 'Field Reports', 'label_hi' => 'फील्ड रिपोर्ट', 'icon' => 'bi-geo-alt', 'perm' => 'ngo.view'],
                    ['module' => 'ngo', 'section' => 'budgets', 'label_en' => 'Project Budgets', 'label_hi' => 'परियोजना बजट', 'icon' => 'bi-pie-chart', 'perm' => 'ngo.manage'],
                    ['module' => 'ngo', 'section' => 'impact', 'label_en' => 'Impact Reports', 'label_hi' => 'प्रभाव रिपोर्ट', 'icon' => 'bi-graph-up-arrow', 'perm' => 'ngo.view'],
                ],
            ],
            [
                'key' => 'volunteers',
                'label_en' => 'Volunteer Management',
                'label_hi' => 'स्वयंसेवक प्रबंधन',
                'icon' => 'bi-person-hearts',
                'items' => [
                    ['module' => 'volunteers', 'section' => 'applications', 'label_en' => 'Applications', 'label_hi' => 'आवेदन', 'icon' => 'bi-inboxes', 'perm' => 'volunteer.manage'],
                    ['module' => 'volunteers', 'section' => 'directory', 'label_en' => 'Volunteer Directory', 'label_hi' => 'स्वयंसेवक सूची', 'icon' => 'bi-person-badge', 'perm' => 'volunteer.view'],
                    ['module' => 'volunteers', 'section' => 'assignments', 'label_en' => 'Assignments', 'label_hi' => 'कार्य आवंटन', 'icon' => 'bi-briefcase', 'perm' => 'volunteer.view'],
                    ['module' => 'volunteers', 'section' => 'history', 'label_en' => 'Participation History', 'label_hi' => 'सहभागिता इतिहास', 'icon' => 'bi-clock', 'perm' => 'volunteer.view'],
                    ['module' => 'volunteers', 'section' => 'certificates', 'label_en' => 'Certificates', 'label_hi' => 'प्रमाणपत्र', 'icon' => 'bi-patch-check', 'perm' => 'volunteer.view'],
                ],
            ],
            [
                'key' => 'research',
                'label_en' => 'Research & Publications',
                'label_hi' => 'अनुसंधान एवं प्रकाशन',
                'icon' => 'bi-journal-richtext',
                'items' => [
                    ['module' => 'research', 'section' => 'submissions', 'label_en' => 'Submissions', 'label_hi' => 'प्रस्तुतियाँ', 'icon' => 'bi-upload', 'perm' => 'research.view'],
                    ['module' => 'research', 'section' => 'reviews', 'label_en' => 'Reviews', 'label_hi' => 'समीक्षा', 'icon' => 'bi-eyeglasses', 'perm' => 'research.review'],
                    ['module' => 'research', 'section' => 'authors', 'label_en' => 'Authors', 'label_hi' => 'लेखक', 'icon' => 'bi-pen', 'perm' => 'research.view'],
                    ['module' => 'research', 'section' => 'publications', 'label_en' => 'Publications', 'label_hi' => 'प्रकाशन', 'icon' => 'bi-journals', 'perm' => 'research.view'],
                    ['module' => 'research', 'section' => 'thesis', 'label_en' => 'Thesis Repository', 'label_hi' => 'शोध प्रबंध संग्रह', 'icon' => 'bi-archive', 'perm' => 'research.view'],
                ],
            ],
            [
                'key' => 'events',
                'label_en' => 'FDPs & Events',
                'label_hi' => 'एफडीपी एवं कार्यक्रम',
                'icon' => 'bi-calendar-event',
                'items' => [
                    ['module' => 'events', 'section' => 'fdp', 'label_en' => 'FDPs', 'label_hi' => 'एफडीपी', 'icon' => 'bi-easel', 'perm' => 'events.view'],
                    ['module' => 'events', 'section' => 'workshops', 'label_en' => 'Workshops', 'label_hi' => 'कार्यशालाएँ', 'icon' => 'bi-tools', 'perm' => 'events.view'],
                    ['module' => 'events', 'section' => 'seminars', 'label_en' => 'Seminars', 'label_hi' => 'संगोष्ठी', 'icon' => 'bi-mic', 'perm' => 'events.view'],
                    ['module' => 'events', 'section' => 'conferences', 'label_en' => 'Conferences', 'label_hi' => 'सम्मेलन', 'icon' => 'bi-globe', 'perm' => 'events.view'],
                    ['module' => 'events', 'section' => 'registrations', 'label_en' => 'Registrations', 'label_hi' => 'पंजीकरण', 'icon' => 'bi-card-checklist', 'perm' => 'events.view'],
                    ['module' => 'events', 'section' => 'attendance', 'label_en' => 'Attendance', 'label_hi' => 'उपस्थिति', 'icon' => 'bi-person-check-fill', 'perm' => 'events.manage'],
                ],
            ],
            [
                'key' => 'awards',
                'label_en' => 'Awards & Fellowships',
                'label_hi' => 'पुरस्कार एवं फ़ेलोशिप',
                'icon' => 'bi-trophy',
                'items' => [
                    ['module' => 'awards', 'section' => 'categories', 'label_en' => 'Categories', 'label_hi' => 'श्रेणियाँ', 'icon' => 'bi-stars', 'perm' => 'awards.view'],
                    ['module' => 'awards', 'section' => 'nominations', 'label_en' => 'Nominations', 'label_hi' => 'नामांकन', 'icon' => 'bi-person-plus', 'perm' => 'awards.view'],
                    ['module' => 'awards', 'section' => 'applications', 'label_en' => 'Applications', 'label_hi' => 'आवेदन', 'icon' => 'bi-file-text', 'perm' => 'awards.view'],
                    ['module' => 'awards', 'section' => 'jury', 'label_en' => 'Jury', 'label_hi' => 'निर्णायक मंडल', 'icon' => 'bi-shield-check', 'perm' => 'awards.manage'],
                    ['module' => 'awards', 'section' => 'evaluation', 'label_en' => 'Evaluation', 'label_hi' => 'मूल्यांकन', 'icon' => 'bi-star-half', 'perm' => 'awards.manage'],
                    ['module' => 'awards', 'section' => 'awardees', 'label_en' => 'Awardees', 'label_hi' => 'विजेता', 'icon' => 'bi-award-fill', 'perm' => 'awards.view'],
                ],
            ],
            [
                'key' => 'documents',
                'label_en' => 'Document & Certificate Studio',
                'label_hi' => 'दस्तावेज़ एवं प्रमाणपत्र स्टूडियो',
                'icon' => 'bi-file-earmark-richtext',
                'items' => [
                    ['module' => 'documents', 'section' => 'templates', 'label_en' => 'Templates', 'label_hi' => 'टेम्पलेट्स', 'icon' => 'bi-layout-text-window', 'perm' => 'document.issue'],
                    ['module' => 'documents', 'section' => 'certificates', 'label_en' => 'Certificates', 'label_hi' => 'प्रमाणपत्र', 'icon' => 'bi-patch-check-fill', 'perm' => 'document.view'],
                    ['module' => 'documents', 'section' => 'id-cards', 'label_en' => 'ID Cards', 'label_hi' => 'पहचान पत्र', 'icon' => 'bi-person-vcard', 'perm' => 'document.view'],
                    ['module' => 'documents', 'section' => 'generate', 'label_en' => 'Generate Documents', 'label_hi' => 'दस्तावेज़ बनाएँ', 'icon' => 'bi-printer', 'perm' => 'document.issue'],
                    ['module' => 'documents', 'section' => 'issued', 'label_en' => 'Issued Documents', 'label_hi' => 'जारी दस्तावेज़', 'icon' => 'bi-folder-check', 'perm' => 'document.view'],
                    ['module' => 'documents', 'section' => 'verify', 'label_en' => 'QR Verification', 'label_hi' => 'क्यूआर सत्यापन', 'icon' => 'bi-qr-code-scan', 'perm' => 'document.verify'],
                    ['module' => 'documents', 'section' => 'revoked', 'label_en' => 'Revoked Documents', 'label_hi' => 'रद्द दस्तावेज़', 'icon' => 'bi-slash-circle', 'perm' => 'document.issue'],
                ],
            ],
            [
                'key' => 'donations',
                'label_en' => 'Donations & Fundraising',
                'label_hi' => 'दान एवं धनसंग्रह',
                'icon' => 'bi-gift',
                'items' => [
                    ['module' => 'donations', 'section' => 'campaigns', 'label_en' => 'Campaigns', 'label_hi' => 'अभियान', 'icon' => 'bi-megaphone', 'perm' => 'donation.view'],
                    ['module' => 'donations', 'section' => 'donors', 'label_en' => 'Donors', 'label_hi' => 'दानदाता', 'icon' => 'bi-people', 'perm' => 'donation.manage'],
                    ['module' => 'donations', 'section' => 'list', 'label_en' => 'Donations', 'label_hi' => 'दान सूची', 'icon' => 'bi-cash-stack', 'perm' => 'donation.view'],
                    ['module' => 'donations', 'section' => 'receipts', 'label_en' => '80G Receipts', 'label_hi' => '80G रसीदें', 'icon' => 'bi-receipt', 'perm' => 'donation.view'],
                    ['module' => 'donations', 'section' => 'refunds', 'label_en' => 'Refunds', 'label_hi' => 'धनवापसी', 'icon' => 'bi-arrow-return-left', 'perm' => 'donation.manage'],
                    ['module' => 'donations', 'section' => 'reports', 'label_en' => 'Reports', 'label_hi' => 'रिपोर्ट', 'icon' => 'bi-file-bar-graph', 'perm' => 'donation.manage'],
                ],
            ],
            [
                'key' => 'finance',
                'label_en' => 'Finance & Accounts',
                'label_hi' => 'वित्त एवं लेखा',
                'icon' => 'bi-wallet2',
                'items' => [
                    ['module' => 'finance', 'section' => 'income', 'label_en' => 'Income', 'label_hi' => 'आय', 'icon' => 'bi-graph-up', 'perm' => 'finance.view'],
                    ['module' => 'finance', 'section' => 'expenses', 'label_en' => 'Expenses', 'label_hi' => 'व्यय', 'icon' => 'bi-graph-down', 'perm' => 'finance.manage'],
                    ['module' => 'finance', 'section' => 'approvals', 'label_en' => 'Approvals', 'label_hi' => 'स्वीकृतियाँ', 'icon' => 'bi-check2-circle', 'perm' => 'finance.approve'],
                    ['module' => 'finance', 'section' => 'project-expenses', 'label_en' => 'Project Expenses', 'label_hi' => 'परियोजना व्यय', 'icon' => 'bi-diagram-2', 'perm' => 'finance.view'],
                    ['module' => 'finance', 'section' => 'reports', 'label_en' => 'Financial Reports', 'label_hi' => 'वित्तीय रिपोर्ट', 'icon' => 'bi-bar-chart-line', 'perm' => 'finance.view'],
                ],
            ],
            [
                'key' => 'cms',
                'label_en' => 'News & Gallery (CMS)',
                'label_hi' => 'समाचार एवं गैलरी',
                'icon' => 'bi-window-desktop',
                'items' => [
                    ['module' => 'cms', 'section' => 'news', 'label_en' => 'News', 'label_hi' => 'समाचार', 'icon' => 'bi-newspaper', 'perm' => 'cms.manage'],
                    ['module' => 'cms', 'section' => 'gallery', 'label_en' => 'Gallery', 'label_hi' => 'गैलरी', 'icon' => 'bi-images', 'perm' => 'cms.manage'],
                    ['module' => 'cms', 'section' => 'announcements', 'label_en' => 'Announcements', 'label_hi' => 'घोषणाएँ', 'icon' => 'bi-broadcast', 'perm' => 'cms.manage'],
                    ['module' => 'cms', 'section' => 'pages', 'label_en' => 'Landing Page Builder', 'label_hi' => 'होमपेज बिल्डर', 'icon' => 'bi-layout-wtf', 'perm' => 'cms.manage'],
                    ['module' => 'cms', 'section' => 'menus', 'label_en' => 'Menus & Sidebar', 'label_hi' => 'मेनू एवं साइडबार', 'icon' => 'bi-list-nested', 'perm' => 'cms.manage'],
                    ['module' => 'cms', 'section' => 'media', 'label_en' => 'Media Library', 'label_hi' => 'मीडिया लाइब्रेरी', 'icon' => 'bi-collection-play', 'perm' => 'cms.manage'],
                    ['module' => 'cms', 'section' => 'policies', 'label_en' => 'Pages, Branding & SEO', 'label_hi' => 'पृष्ठ एवं एसईओ', 'icon' => 'bi-file-lock', 'perm' => 'cms.manage'],
                ],
            ],
            [
                'key' => 'reports',
                'label_en' => 'Reports & Exports',
                'label_hi' => 'रिपोर्ट एवं निर्यात',
                'icon' => 'bi-bar-chart',
                'items' => [
                    ['module' => 'reports', 'section' => 'academic', 'label_en' => 'Academic Reports', 'label_hi' => 'शैक्षणिक रिपोर्ट', 'icon' => 'bi-file-spreadsheet', 'perm' => 'reports.academic'],
                    ['module' => 'reports', 'section' => 'admissions', 'label_en' => 'Admission Reports', 'label_hi' => 'प्रवेश रिपोर्ट', 'icon' => 'bi-person-plus', 'perm' => 'reports.academic'],
                    ['module' => 'reports', 'section' => 'students', 'label_en' => 'Student Reports', 'label_hi' => 'विद्यार्थी रिपोर्ट', 'icon' => 'bi-people', 'perm' => 'reports.academic'],
                    ['module' => 'reports', 'section' => 'attendance', 'label_en' => 'Attendance Reports', 'label_hi' => 'उपस्थिति रिपोर्ट', 'icon' => 'bi-calendar-range', 'perm' => 'reports.academic'],
                    ['module' => 'reports', 'section' => 'fees', 'label_en' => 'Fee Reports', 'label_hi' => 'शुल्क रिपोर्ट', 'icon' => 'bi-cash', 'perm' => 'reports.finance'],
                    ['module' => 'reports', 'section' => 'ngo', 'label_en' => 'NGO Reports', 'label_hi' => 'एनजीओ रिपोर्ट', 'icon' => 'bi-heart', 'perm' => 'reports.ngo'],
                    ['module' => 'reports', 'section' => 'volunteers', 'label_en' => 'Volunteer Reports', 'label_hi' => 'स्वयंसेवक रिपोर्ट', 'icon' => 'bi-person-check', 'perm' => 'reports.ngo'],
                    ['module' => 'reports', 'section' => 'research', 'label_en' => 'Research Reports', 'label_hi' => 'अनुसंधान रिपोर्ट', 'icon' => 'bi-journal', 'perm' => 'reports.research'],
                    ['module' => 'reports', 'section' => 'events', 'label_en' => 'Event Reports', 'label_hi' => 'कार्यक्रम रिपोर्ट', 'icon' => 'bi-calendar2-event', 'perm' => 'reports.academic'],
                    ['module' => 'reports', 'section' => 'finance', 'label_en' => 'Finance Reports', 'label_hi' => 'वित्तीय रिपोर्ट', 'icon' => 'bi-currency-rupee', 'perm' => 'reports.finance'],
                    ['module' => 'reports', 'section' => 'export', 'label_en' => 'Export Centre', 'label_hi' => 'निर्यात केंद्र', 'icon' => 'bi-download', 'perm' => 'reports.export'],
                ],
            ],
            [
                'key' => 'administration',
                'label_en' => 'Administration & Settings',
                'label_hi' => 'प्रशासन एवं सेटिंग्स',
                'icon' => 'bi-shield-lock',
                'items' => [
                    ['module' => 'admin', 'section' => 'users', 'label_en' => 'Users', 'label_hi' => 'उपयोगकर्ता', 'icon' => 'bi-person-gear', 'perm' => 'admin.users'],
                    ['module' => 'admin', 'section' => 'roles', 'label_en' => 'Roles', 'label_hi' => 'भूमिकाएँ', 'icon' => 'bi-person-badge-fill', 'perm' => 'admin.roles'],
                    ['module' => 'admin', 'section' => 'permissions', 'label_en' => 'Permissions', 'label_hi' => 'अनुमतियाँ', 'icon' => 'bi-key', 'perm' => 'admin.roles'],
                    ['module' => 'admin', 'section' => 'approvals', 'label_en' => 'Approvals', 'label_hi' => 'अनुमोदन', 'icon' => 'bi-check-square', 'perm' => 'approvals.manage'],
                    ['module' => 'admin', 'section' => 'audit-logs', 'label_en' => 'Audit Logs', 'label_hi' => 'ऑडिट लॉग', 'icon' => 'bi-journal-code', 'perm' => 'admin.logs'],
                    ['module' => 'admin', 'section' => 'security-logs', 'label_en' => 'Security Logs', 'label_hi' => 'सुरक्षा लॉग', 'icon' => 'bi-shield-exclamation', 'perm' => 'admin.logs'],
                    ['module' => 'admin', 'section' => 'org-settings', 'label_en' => 'Organisation Settings', 'label_hi' => 'संस्था सेटिंग्स', 'icon' => 'bi-sliders', 'perm' => 'admin.settings'],
                    ['module' => 'admin', 'section' => 'lang-settings', 'label_en' => 'Language Settings', 'label_hi' => 'भाषा सेटिंग्स', 'icon' => 'bi-translate', 'perm' => 'admin.settings'],
                    ['module' => 'admin', 'section' => 'payment-settings', 'label_en' => 'Payment Settings', 'label_hi' => 'भुगतान सेटिंग्स', 'icon' => 'bi-credit-card-2-back', 'perm' => 'admin.settings'],
                    ['module' => 'admin', 'section' => 'system-config', 'label_en' => 'System Configuration', 'label_hi' => 'सिस्टम विन्यास', 'icon' => 'bi-cpu', 'perm' => 'admin.settings'],
                ],
            ],
        ];
    }

    public static function forUser(PDO $pdo, array $user): array
    {
        $granted = Permissions::allForRole($pdo, (int) $user['role_id']);
        $isSuper = ($user['role_slug'] ?? '') === 'super_admin';

        $filtered = [];
        foreach (self::groups() as $group) {
            $visibleItems = [];
            foreach ($group['items'] as $item) {
                if ($isSuper || in_array($item['perm'], $granted, true)) {
                    $visibleItems[] = $item;
                }
            }
            if (!empty($visibleItems)) {
                $group['items'] = $visibleItems;
                $filtered[] = $group;
            }
        }
        return $filtered;
    }
}

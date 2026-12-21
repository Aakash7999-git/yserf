<?php

declare(strict_types=1);

namespace Yserf\Services;

use PDO;
use RuntimeException;
use Yserf\Core\Translator;

/**
 * Single server-side source of truth for dynamic Course, Certification,
 * Multi-Course Program Bundle, Promotional Discount & Scholarship pricing.
 */
final class PricingService
{
    public static function formatInr(float $amount, bool $freeWhenZero = false): string
    {
        $clean = max(0.0, round($amount, 2));
        if ($freeWhenZero && $clean <= 0.0) {
            return 'FREE';
        }
        $decimals = (abs($clean - round($clean)) >= 0.01) ? 2 : 0;
        return '₹' . number_format($clean, $decimals);
    }

    /**
     * Active scheduled promotions/scholarships within their optional date window.
     */
    public static function activePromotions(PDO $pdo): array
    {
        $stmt = $pdo->query(
            'SELECT * FROM pricing_promotions
             WHERE active = 1
               AND (starts_at IS NULL OR starts_at <= NOW())
               AND (ends_at IS NULL OR ends_at >= NOW())
             ORDER BY FIELD(promo_type, "promotional", "scholarship", "coupon"), id ASC'
        );
        return $stmt->fetchAll() ?: [];
    }

    /**
     * All promotions for admin management (including scheduled/inactive).
     */
    public static function allPromotions(PDO $pdo): array
    {
        return $pdo->query('SELECT * FROM pricing_promotions ORDER BY active DESC, id DESC')->fetchAll() ?: [];
    }

    public static function promoMatchesTarget(array $promo, string $targetType, array $target): bool
    {
        $scopeType = (string) ($promo['scope_type'] ?? 'global');
        $scopeVal = trim((string) ($promo['scope_value'] ?? ''));

        if ($scopeType === 'global') {
            return true;
        }
        if ($targetType === 'program') {
            if ($scopeType === 'program') {
                if ($scopeVal === '' || (int) $scopeVal === (int) ($target['id'] ?? 0) || strcasecmp($scopeVal, (string) ($target['code'] ?? '')) === 0) {
                    return true;
                }
            }
            return false;
        }
        // Course target
        if ($scopeType === 'category') {
            return strcasecmp($scopeVal, (string) ($target['category_en'] ?? '')) === 0;
        }
        if ($scopeType === 'course') {
            return (int) $scopeVal === (int) ($target['id'] ?? 0) || strcasecmp($scopeVal, (string) ($target['code'] ?? '')) === 0;
        }
        return false;
    }

    public static function computePromoDiscount(array $promo, float $tuitionAmount, float $certAmount = 0.0): float
    {
        if ($tuitionAmount <= 0.0 && ($certAmount <= 0.0 || empty($promo['applies_to_cert']))) {
            return 0.0;
        }
        $eligibleBase = $tuitionAmount + (!empty($promo['applies_to_cert']) ? $certAmount : 0.0);
        if ($eligibleBase <= 0.0) {
            return 0.0;
        }
        $val = max(0.0, (float) ($promo['discount_value'] ?? 0));
        if (($promo['discount_type'] ?? 'percentage') === 'percentage') {
            $pct = min(100.0, $val);
            $disc = round($eligibleBase * ($pct / 100.0), 0);
        } else {
            $disc = round($val, 0);
        }
        return max(0.0, min($eligibleBase, $disc));
    }

    /**
     * Enrich a single course row with dynamic tuition, automatic promo,
     * certification breakdown, package calculation, and eligible scholarships.
     */
    public static function enrichCourse(array $course, array $activePromos): array
    {
        $baseTuition = max(0.0, (float) ($course['base_fee'] ?? 0));
        if ($baseTuition <= 0.0 && empty($course['is_free']) && (float) ($course['fees'] ?? 0) > 0.0) {
            $baseTuition = max(0.0, (float) $course['fees']);
        }
        $isFree = !empty($course['is_free']) || ($baseTuition <= 0.0);
        if ($isFree) {
            $baseTuition = 0.0;
        }

        $enrollmentFee = $isFree ? 0.0 : max(0.0, (float) ($course['enrollment_fee'] ?? 0));
        $certMode = (string) ($course['certification_mode'] ?? 'paid_optional');
        if (!in_array($certMode, ['included', 'paid_optional', 'premium_only', 'not_applicable'], true)) {
            $certMode = 'paid_optional';
        }

        $certExam = in_array($certMode, ['included', 'not_applicable'], true) ? 0.0 : max(0.0, (float) ($course['cert_exam_fee'] ?? 0));
        $certIssuance = in_array($certMode, ['included', 'not_applicable'], true) ? 0.0 : max(0.0, (float) ($course['cert_issuance_fee'] ?? 0));
        $certPractical = in_array($certMode, ['included', 'not_applicable'], true) ? 0.0 : max(0.0, (float) ($course['practical_assessment_fee'] ?? 0));
        $certTotal = round($certExam + $certIssuance + $certPractical, 2);

        // Automatic active promotional discount (promo_type = 'promotional')
        $autoPromo = null;
        $autoDiscount = 0.0;
        if (!$isFree) {
            foreach ($activePromos as $p) {
                if (($p['promo_type'] ?? '') !== 'promotional') {
                    continue;
                }
                if (!self::promoMatchesTarget($p, 'course', $course)) {
                    continue;
                }
                $d = self::computePromoDiscount($p, $baseTuition, 0.0);
                if ($d > $autoDiscount) {
                    $autoDiscount = $d;
                    $autoPromo = $p;
                }
            }
        }

        $currentTuition = max(0.0, round($baseTuition - $autoDiscount, 2));
        $discountPct = ($baseTuition > 0.0 && $autoDiscount > 0.0)
            ? (int) round(($autoDiscount / $baseTuition) * 100)
            : 0;

        $courseOnlyOriginal = round($baseTuition + $enrollmentFee, 2);
        $courseOnlyCurrent = round($currentTuition + $enrollmentFee, 2);

        // Package calculation — NEVER double charge if certification is already included
        $pkgDiscPct = ($certMode === 'paid_optional' || $certMode === 'premium_only')
            ? min(50.0, max(0.0, (float) ($course['package_discount_pct'] ?? 0)))
            : 0.0;

        $separateCertPackageGross = round($courseOnlyCurrent + $certTotal, 2);
        $packageSavings = 0.0;
        if ($certTotal > 0.0 && $pkgDiscPct > 0.0) {
            // Apply bundle discount cleanly onto (current tuition + cert fee)
            $packageSavings = round(($currentTuition + $certTotal) * ($pkgDiscPct / 100.0), 0);
        }
        $packageTotal = max(0.0, round($separateCertPackageGross - $packageSavings, 0));
        if ($certMode === 'included' || $certMode === 'not_applicable') {
            $packageTotal = $courseOnlyCurrent;
            $packageSavings = 0.0;
        }

        // Eligible manual scholarships/coupons (display only — validated server-side at checkout)
        $scholarships = [];
        foreach ($activePromos as $p) {
            if (($p['promo_type'] ?? '') === 'promotional') {
                continue;
            }
            if (self::promoMatchesTarget($p, 'course', $course)) {
                $scholarships[] = [
                    'code' => $p['code'],
                    'title_en' => $p['title_en'],
                    'title_hi' => $p['title_hi'] ?: $p['title_en'],
                    'promo_type' => $p['promo_type'],
                    'discount_type' => $p['discount_type'],
                    'discount_value' => (float) $p['discount_value'],
                ];
            }
        }

        $course['pricing'] = [
            'is_free' => $isFree,
            'skill_level' => (string) ($course['skill_level'] ?: 'Beginner'),
            'duration_hours' => max(1, (int) ($course['duration_hours'] ?: 120)),
            'enrollment_fee' => $enrollmentFee,
            'original_tuition' => $baseTuition,
            'auto_promo_code' => $autoPromo['code'] ?? null,
            'auto_promo_title' => $autoPromo['title_en'] ?? null,
            'auto_discount' => $autoDiscount,
            'discount_pct' => $discountPct,
            'current_tuition' => $currentTuition,
            'course_only_original' => $courseOnlyOriginal,
            'course_only_total' => $courseOnlyCurrent,
            'certification_mode' => $certMode,
            'cert_exam_fee' => $certExam,
            'cert_issuance_fee' => $certIssuance,
            'practical_assessment_fee' => $certPractical,
            'cert_total_fee' => $certTotal,
            'package_discount_pct' => $pkgDiscPct,
            'package_savings' => $packageSavings,
            'package_total_fee' => $packageTotal,
            'display_price' => self::formatInr($courseOnlyCurrent, $isFree),
            'display_original' => self::formatInr($courseOnlyOriginal, false),
            'display_package' => ($certMode === 'not_applicable')
                ? 'N/A'
                : self::formatInr($packageTotal, $isFree && $certTotal <= 0.0),
            'eligible_promos' => $scholarships,
        ];

        return $course;
    }

    public static function courseCatalog(PDO $pdo, bool $publishedOnly = true): array
    {
        $sql = 'SELECT c.*, d.name_en AS dept_name_en, d.name_hi AS dept_name_hi
                FROM courses c
                LEFT JOIN departments d ON d.id = c.department_id';
        if ($publishedOnly) {
            $sql .= ' WHERE c.status = "published" AND c.pricing_active = 1';
        }
        $sql .= ' ORDER BY c.code ASC';

        $rows = $pdo->query($sql)->fetchAll() ?: [];
        $promos = self::activePromotions($pdo);
        foreach ($rows as &$r) {
            $r = self::enrichCourse($r, $promos);
        }
        unset($r);
        return $rows;
    }

    public static function courseById(PDO $pdo, int $courseId, bool $publishedOnly = true): ?array
    {
        $sql = 'SELECT c.*, d.name_en AS dept_name_en, d.name_hi AS dept_name_hi
                FROM courses c
                LEFT JOIN departments d ON d.id = c.department_id
                WHERE c.id = ?';
        if ($publishedOnly) {
            $sql .= ' AND c.status = "published" AND c.pricing_active = 1';
        }
        $stmt = $pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute([$courseId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return self::enrichCourse($row, self::activePromotions($pdo));
    }

    /**
     * Multi-course Programs dynamically priced from their linked program_courses rows.
     */
    public static function programCatalog(PDO $pdo, bool $publishedOnly = true): array
    {
        $sql = 'SELECT p.*, d.name_en AS dept_name_en, d.name_hi AS dept_name_hi
                FROM programs p
                LEFT JOIN departments d ON d.id = p.department_id';
        if ($publishedOnly) {
            $sql .= ' WHERE p.status = "published"';
        }
        $sql .= ' ORDER BY p.is_featured DESC, p.id ASC';
        $programs = $pdo->query($sql)->fetchAll() ?: [];
        if (empty($programs)) {
            return [];
        }

        // Index enriched courses by ID (never mixing unlinked courses)
        $allCourses = self::courseCatalog($pdo, false);
        $courseMap = [];
        foreach ($allCourses as $c) {
            $courseMap[(int) $c['id']] = $c;
        }

        $links = $pdo->query('SELECT * FROM program_courses ORDER BY sort_order ASC, id ASC')->fetchAll() ?: [];
        $groupedLinks = [];
        foreach ($links as $lnk) {
            $pid = (int) $lnk['program_id'];
            $cid = (int) $lnk['course_id'];
            if (isset($courseMap[$cid])) {
                if ($publishedOnly && ($courseMap[$cid]['status'] ?? '') !== 'published') {
                    continue;
                }
                $groupedLinks[$pid][] = $courseMap[$cid];
            }
        }

        $promos = self::activePromotions($pdo);

        foreach ($programs as &$prog) {
            $pid = (int) $prog['id'];
            $included = $groupedLinks[$pid] ?? [];
            $combinedTuition = 0.0;
            $combinedOriginal = 0.0;
            $totalHours = 0;
            $includedSummary = [];

            foreach ($included as $ic) {
                $pr = $ic['pricing'];
                $combinedOriginal += $pr['original_tuition'];
                $combinedTuition += $pr['current_tuition'];
                $totalHours += $pr['duration_hours'];
                $includedSummary[] = [
                    'id' => (int) $ic['id'],
                    'code' => $ic['code'],
                    'title_en' => $ic['title_en'],
                    'title_hi' => $ic['title_hi'] ?: $ic['title_en'],
                    'category_en' => (string) ($ic['category_en'] ?? ''),
                    'category_hi' => (string) (($ic['category_hi'] ?? '') ?: ($ic['category_en'] ?? '')),
                    'description_en' => (string) ($ic['description_en'] ?? ''),
                    'description_hi' => (string) (($ic['description_hi'] ?? '') ?: ($ic['description_en'] ?? '')),
                    'eligibility' => (string) ($ic['eligibility'] ?? ''),
                    'eligibility_hi' => Translator::labelBi((string) ($ic['eligibility'] ?? '')),
                    'mode' => (string) ($ic['mode'] ?? 'Hybrid / Classroom'),
                    'mode_hi' => Translator::labelBi((string) ($ic['mode'] ?? 'Hybrid / Classroom')),
                    'certificate_type' => (string) ($ic['certificate_type'] ?? 'YSERF QR Certificate'),
                    'certificate_type_hi' => Translator::labelBi((string) ($ic['certificate_type'] ?? 'YSERF QR Certificate')),
                    'faculty_name' => (string) ($ic['faculty_name'] ?? 'YSERF Faculty'),
                    'duration' => $ic['duration'],
                    'duration_hi' => Translator::labelBi((string) ($ic['duration'] ?? '')),
                    'duration_hours' => $pr['duration_hours'],
                    'skill_level' => $pr['skill_level'],
                    'skill_level_hi' => Translator::labelBi((string) ($pr['skill_level'] ?? '')),
                    'course_fee' => $pr['current_tuition'],
                    'is_free' => $pr['is_free'],
                ];
            }

            $mode = (string) ($prog['pricing_mode'] ?? 'auto_calculated');
            $certIncluded = !empty($prog['cert_included']);
            $certFee = $certIncluded ? 0.0 : max(0.0, (float) ($prog['cert_fee'] ?? 0));
            $bundlePct = min(80.0, max(0.0, (float) ($prog['bundle_discount_pct'] ?? 0)));

            if ($mode === 'free') {
                $tuitionPayable = 0.0;
                $certFee = 0.0;
            } elseif ($mode === 'fixed_override') {
                $tuitionPayable = max(0.0, round((float) ($prog['fixed_price'] ?? 0), 0));
            } else {
                $tuitionPayable = round(max(0.0, $combinedTuition * (1.0 - $bundlePct / 100.0)), 0);
            }

            $isFree = ($mode === 'free') || ($tuitionPayable <= 0.0 && $certFee <= 0.0);
            $finalPrice = $isFree ? 0.0 : round($tuitionPayable + $certFee, 0);
            $savings = max(0.0, round($combinedOriginal - $tuitionPayable, 2));
            $savingsPct = $combinedOriginal > 0.0 ? (int) round(($savings / $combinedOriginal) * 100) : 0;

            $eligiblePromos = [];
            if (!empty($prog['scholarship_eligible'])) {
                foreach ($promos as $pm) {
                    if (self::promoMatchesTarget($pm, 'program', $prog) || ($pm['scope_type'] === 'global' && $pm['promo_type'] === 'scholarship')) {
                        $eligiblePromos[] = [
                            'code' => $pm['code'],
                            'title_en' => $pm['title_en'],
                            'promo_type' => $pm['promo_type'],
                            'discount_type' => $pm['discount_type'],
                            'discount_value' => (float) $pm['discount_value'],
                        ];
                    }
                }
            }

            $prog['included_courses'] = $includedSummary;
            $prog['pricing'] = [
                'is_free' => $isFree,
                'pricing_mode' => $mode,
                'course_count' => count($includedSummary),
                'total_hours' => $totalHours,
                'combined_original' => round($combinedOriginal, 2),
                'combined_current' => round($combinedTuition, 2),
                'bundle_discount_pct' => $bundlePct,
                'program_tuition' => $tuitionPayable,
                'cert_included' => $certIncluded,
                'cert_fee' => $certFee,
                'final_price' => $finalPrice,
                'savings_amount' => $savings,
                'savings_pct' => $savingsPct,
                'display_price' => self::formatInr($finalPrice, $isFree),
                'display_combined' => self::formatInr($combinedOriginal, false),
                'eligible_promos' => $eligiblePromos,
            ];
        }
        unset($prog);

        return $programs;
    }

    /**
     * Authoritative server-side breakdown calculator used by pricing quote API,
     * public admission checkout submission, and Razorpay order creation.
     */
    public static function calculateQuote(PDO $pdo, array $params): array
    {
        $option = (string) ($params['option'] ?? 'course_only');
        if (!in_array($option, ['course_only', 'course_with_cert', 'program_bundle'], true)) {
            $option = 'course_only';
        }
        $courseId = (int) ($params['courseId'] ?? 0);
        $programId = (int) ($params['programId'] ?? 0);
        $promoCode = strtoupper(trim((string) ($params['promoCode'] ?? '')));

        $activePromos = self::activePromotions($pdo);

        if ($option === 'program_bundle' || ($programId > 0 && $courseId <= 0)) {
            $programs = self::programCatalog($pdo, true);
            $program = null;
            foreach ($programs as $pr) {
                if ((int) $pr['id'] === $programId) {
                    $program = $pr;
                    break;
                }
            }
            if (!$program) {
                throw new RuntimeException('Selected program is unavailable or inactive.', 404);
            }

            $prData = $program['pricing'];
            $tuition = (float) $prData['program_tuition'];
            $certFee = (float) $prData['cert_fee'];
            $promoRow = null;
            $promoDiscount = 0.0;

            if ($promoCode !== '' && !$prData['is_free']) {
                foreach ($activePromos as $pm) {
                    if (strcasecmp((string) $pm['code'], $promoCode) === 0) {
                        $matches = self::promoMatchesTarget($pm, 'program', $program)
                            || ($pm['scope_type'] === 'global' && !empty($program['scholarship_eligible']));
                        if ($matches) {
                            $promoRow = $pm;
                            $promoDiscount = self::computePromoDiscount($pm, $tuition, $certFee);
                        }
                        break;
                    }
                }
                if (!$promoRow) {
                    throw new RuntimeException("Promo or scholarship code '{$promoCode}' is invalid, expired, or ineligible for this program.", 422);
                }
            }

            $finalPayable = $prData['is_free'] ? 0.0 : max(0.0, round($tuition + $certFee - $promoDiscount, 2));
            return [
                'selection_type' => 'program_bundle',
                'option' => 'program_bundle',
                'course_id' => !empty($program['included_courses']) ? (int) $program['included_courses'][0]['id'] : null,
                'program_id' => (int) $program['id'],
                'item_code' => $program['code'],
                'item_title' => $program['title_en'],
                'item_title_hi' => $program['title_hi'] ?: $program['title_en'],
                'skill_level' => $program['skill_level'],
                'skill_level_hi' => Translator::labelBi((string) ($program['skill_level'] ?? '')),
                'duration' => $program['duration_label'],
                'duration_hi' => Translator::labelBi((string) ($program['duration_label'] ?? '')),
                'is_free' => ($finalPayable <= 0.0),
                'base_tuition' => $prData['combined_original'],
                'auto_promo_discount' => $prData['savings_amount'],
                'bundle_savings' => $prData['savings_amount'],
                'course_tuition' => $tuition,
                'enrollment_fee' => 0.0,
                'cert_mode' => $prData['cert_included'] ? 'included' : 'paid_optional',
                'cert_exam_fee' => 0.0,
                'cert_issuance_fee' => 0.0,
                'practical_fee' => 0.0,
                'cert_fee' => $certFee,
                'package_savings' => 0.0,
                'promo_id' => $promoRow ? (int) $promoRow['id'] : null,
                'promo_code' => $promoRow ? (string) $promoRow['code'] : null,
                'promo_title' => $promoRow ? (string) $promoRow['title_en'] : null,
                'promo_discount' => $promoDiscount,
                'total_discount' => round($prData['savings_amount'] + $promoDiscount, 2),
                'final_payable' => $finalPayable,
                'display_final' => self::formatInr($finalPayable, true),
                'currency' => 'INR',
                'included_courses' => $program['included_courses'],
            ];
        }

        // Individual course quote
        $course = self::courseById($pdo, $courseId, true);
        if (!$course) {
            throw new RuntimeException('Selected course is unavailable or inactive.', 404);
        }

        $p = $course['pricing'];
        $wantCert = ($option === 'course_with_cert');
        if ($p['certification_mode'] === 'included') {
            $wantCert = true;
            $option = 'course_with_cert';
        } elseif ($p['certification_mode'] === 'not_applicable') {
            $wantCert = false;
            $option = 'course_only';
        }

        $tuition = (float) $p['current_tuition'];
        $enrollFee = (float) $p['enrollment_fee'];
        $certExam = ($wantCert && $p['certification_mode'] !== 'included') ? (float) $p['cert_exam_fee'] : 0.0;
        $certIssuance = ($wantCert && $p['certification_mode'] !== 'included') ? (float) $p['cert_issuance_fee'] : 0.0;
        $certPractical = ($wantCert && $p['certification_mode'] !== 'included') ? (float) $p['practical_assessment_fee'] : 0.0;
        $certTotal = round($certExam + $certIssuance + $certPractical, 2);

        // Package discount only when paid certification is bundled & never double-charged
        $pkgSavings = $wantCert ? (float) $p['package_savings'] : 0.0;
        $subBeforeManualPromo = max(0.0, round($tuition + $enrollFee + $certTotal - $pkgSavings, 2));

        $promoRow = null;
        $manualPromoDiscount = 0.0;
        if ($promoCode !== '' && $subBeforeManualPromo > 0.0) {
            foreach ($activePromos as $pm) {
                if (strcasecmp((string) $pm['code'], $promoCode) === 0) {
                    if (($pm['promo_type'] ?? '') === 'promotional') {
                        // Already applied automatically if eligible
                        $promoRow = $pm;
                        $manualPromoDiscount = 0.0;
                        break;
                    }
                    if (self::promoMatchesTarget($pm, 'course', $course)) {
                        $promoRow = $pm;
                        $manualPromoDiscount = self::computePromoDiscount($pm, max(0.0, $tuition - $pkgSavings), $certTotal);
                    }
                    break;
                }
            }
            if (!$promoRow) {
                throw new RuntimeException("Promo or scholarship code '{$promoCode}' is invalid, expired, or ineligible for this course.", 422);
            }
        }

        $finalPayable = max(0.0, round($subBeforeManualPromo - $manualPromoDiscount, 2));

        return [
            'selection_type' => 'course',
            'option' => $option,
            'course_id' => (int) $course['id'],
            'program_id' => null,
            'item_code' => $course['code'],
            'item_title' => $course['title_en'],
            'item_title_hi' => $course['title_hi'] ?: $course['title_en'],
            'category_en' => $course['category_en'],
            'category_hi' => $course['category_hi'] ?: $course['category_en'],
            'skill_level' => $p['skill_level'],
            'skill_level_hi' => Translator::labelBi((string) ($p['skill_level'] ?? '')),
            'duration' => $course['duration'],
            'duration_hi' => Translator::labelBi((string) ($course['duration'] ?? '')),
            'duration_hours' => $p['duration_hours'],
            'is_free' => ($finalPayable <= 0.0),
            'base_tuition' => $p['original_tuition'],
            'auto_promo_code' => $p['auto_promo_code'],
            'auto_promo_title' => $p['auto_promo_title'],
            'auto_promo_discount' => $p['auto_discount'],
            'course_tuition' => $tuition,
            'enrollment_fee' => $enrollFee,
            'cert_mode' => $p['certification_mode'],
            'cert_selected' => $wantCert,
            'cert_exam_fee' => $certExam,
            'cert_issuance_fee' => $certIssuance,
            'practical_fee' => $certPractical,
            'cert_fee' => $certTotal,
            'package_discount_pct' => $wantCert ? $p['package_discount_pct'] : 0.0,
            'package_savings' => $pkgSavings,
            'promo_id' => $promoRow ? (int) $promoRow['id'] : null,
            'promo_code' => $promoRow ? (string) $promoRow['code'] : null,
            'promo_title' => $promoRow ? (string) $promoRow['title_en'] : null,
            'promo_discount' => $manualPromoDiscount,
            'total_discount' => round($p['auto_discount'] + $pkgSavings + $manualPromoDiscount, 2),
            'final_payable' => $finalPayable,
            'display_final' => self::formatInr($finalPayable, true),
            'currency' => 'INR',
            'eligible_promos' => $p['eligible_promos'],
        ];
    }
}

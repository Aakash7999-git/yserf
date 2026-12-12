<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;
use Yserf\Security;
use Yserf\Services\DocumentStudioService;

$app = App::boot(dirname(__DIR__));
$pdo = $app->pdo();
$baseUrl = (rtrim((string) $app->config('base_url'), '/') ?: 'http://127.0.0.1:8000') . '/';

$passed = 0;
$failed = 0;

function p8Assert(bool $cond, string $label, string $detail = ''): void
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

function p8Http(string $url, string $method = 'GET', ?array $json = null, ?string $cookieFile = null): array
{
    $ch = curl_init($url);
    $headers = ['Accept: application/json, text/html'];
    if ($json !== null) {
        $headers[] = 'Content-Type: application/json';
    }
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CUSTOMREQUEST => $method,
    ]);
    if ($json !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json));
    }
    if ($cookieFile !== null) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    $raw = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $hdrSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    return ['status' => $status, 'body' => substr($raw, $hdrSize)];
}

function p8Login(string $baseUrl, string $email, string $password): string
{
    $ck = tempnam(sys_get_temp_dir(), 'yserf_p8_');
    $csrf = json_decode(p8Http($baseUrl . 'api.php?action=csrf', 'GET', null, $ck)['body'], true)['csrfToken'] ?? '';
    p8Http($baseUrl . 'api.php?action=login', 'POST', [
        'csrfToken' => $csrf,
        'email' => $email,
        'password' => $password,
    ], $ck);
    return $ck;
}

// 1. Security helpers
p8Assert(Security::csvSafe('=CMD|calc') === "'=CMD|calc", 'CSV formula injection neutralized');
p8Assert(Security::csvSafe('Normal Text') === 'Normal Text', 'Normal CSV text unchanged');

// 2. Razorpay compliance & signature rejection
$admCk = p8Login($baseUrl, 'admin@yserf.org', 'Yserf@2026!');
$admCsrf = json_decode(p8Http($baseUrl . 'api.php?action=csrf', 'GET', null, $admCk)['body'], true)['csrfToken'] ?? '';

$rzpOrder = p8Http($baseUrl . 'api.php?action=razorpay_create_order', 'POST', [
    'csrfToken' => $admCsrf,
    'purpose' => 'donation',
    'referenceId' => 1,
    'amount' => 500,
], $admCk);
p8Assert($rzpOrder['status'] === 503, 'Razorpay order creation returns 503 when merchant keys unconfigured', "HTTP {$rzpOrder['status']}");

$rzpBadSig = p8Http($baseUrl . 'api.php?action=razorpay_verify', 'POST', [
    'csrfToken' => $admCsrf,
    'razorpay_order_id' => 'order_fake',
    'razorpay_payment_id' => 'pay_fake',
    'razorpay_signature' => 'bad_sig',
], $admCk);
p8Assert($rzpBadSig['status'] === 400, 'Razorpay invalid payment signature rejected with 400', "HTTP {$rzpBadSig['status']}");

$rzpWebhook = p8Http($baseUrl . 'api.php?action=razorpay_webhook', 'POST', ['event' => 'payment.captured']);
p8Assert($rzpWebhook['status'] === 401, 'Razorpay webhook invalid signature rejected with 401', "HTTP {$rzpWebhook['status']}");

// 3. Degree/Diploma blocklist
$degBlock = p8Http($baseUrl . 'api.php?action=issue_document', 'POST', [
    'csrfToken' => $admCsrf,
    'documentType' => 'Bachelor Degree Certificate',
    'holderName' => 'Test Student',
], $admCk);
p8Assert($degBlock['status'] === 403, 'Degree/Diploma issuance blocked with 403', "HTTP {$degBlock['status']}");

// 4. Cross-role IDOR & permission tests
$stuCk = p8Login($baseUrl, 'aarav.s@yserf-scholar.org', 'Yserf@2026!');
$stuCsrf = json_decode(p8Http($baseUrl . 'api.php?action=csrf', 'GET', null, $stuCk)['body'], true)['csrfToken'] ?? '';

p8Assert(p8Http($baseUrl . 'portal.php?module=admin&section=users', 'GET', null, $stuCk)['status'] === 403, 'Student blocked from Admin Users (403)');
p8Assert(p8Http($baseUrl . 'portal.php?module=finance&section=expenses', 'GET', null, $stuCk)['status'] === 403, 'Student blocked from Finance (403)');
p8Assert(p8Http($baseUrl . 'api.php?action=approve_admission', 'POST', ['csrfToken' => $stuCsrf, 'applicationId' => 1], $stuCk)['status'] === 403, 'Student blocked from approve_admission API (403)');
p8Assert(p8Http($baseUrl . 'api.php?action=issue_document', 'POST', ['csrfToken' => $stuCsrf, 'documentType' => 'Certificate', 'holderName' => 'X'], $stuCk)['status'] === 403, 'Student blocked from issue_document API (403)');

// Donor trying to download another student's document
$donCk = p8Login($baseUrl, 'donor@yserf.org', 'Yserf@2026!');
$stuDocSerial = (string) $pdo->query('SELECT serial_number FROM documents WHERE student_id IS NOT NULL LIMIT 1')->fetchColumn();
if ($stuDocSerial !== '') {
    $donDocRes = p8Http($baseUrl . 'document.php?serial=' . urlencode($stuDocSerial), 'GET', null, $donCk);
    p8Assert($donDocRes['status'] === 403, 'Donor blocked from downloading student document (403)', "HTTP {$donDocRes['status']}");
}

// 5. Protected PDF generation & authenticated download
$anyDocId = (int) $pdo->query('SELECT id FROM documents WHERE status="issued" LIMIT 1')->fetchColumn();
$pdfPath = DocumentStudioService::generatePdfForDocument($pdo, $anyDocId);
p8Assert(is_file($pdfPath) && filesize($pdfPath) > 1000, 'Dompdf + QR SVG generates valid PDF outside webroot', basename($pdfPath));

$anySerial = (string) $pdo->query("SELECT serial_number FROM documents WHERE id = {$anyDocId}")->fetchColumn();
$admDocRes = p8Http($baseUrl . 'document.php?serial=' . urlencode($anySerial), 'GET', null, $admCk);
p8Assert($admDocRes['status'] === 200 && str_starts_with($admDocRes['body'], '%PDF-'), 'Super Admin downloads PDF via protected document.php (200)');

@unlink($admCk);
@unlink($stuCk);
@unlink($donCk);

echo "\nPHASE 8 SUITE SUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);

<?php

declare(strict_types=1);

namespace Yserf\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Dompdf\Dompdf;
use Dompdf\Options;
use PDO;
use Yserf\Core\App;

final class DocumentStudioService
{
    public static function generatePdfForDocument(PDO $pdo, int $documentId): string
    {
        $stmt = $pdo->prepare('SELECT * FROM documents WHERE id = ? LIMIT 1');
        $stmt->execute([$documentId]);
        $doc = $stmt->fetch();
        if (!$doc) {
            throw new \RuntimeException('Document record not found.');
        }

        $docType = (string) $doc['document_type'];
        if (stripos($docType, 'degree') !== false || stripos($docType, 'diploma') !== false) {
            throw new \RuntimeException('Degree/Diploma generation is disabled until statutory authority is documented.');
        }

        $app = App::get();
        $baseUrl = rtrim((string) $app->config('base_url'), '/');
        $verifyUrl = ($baseUrl !== '' ? $baseUrl : '') . '/index.php?page=impact&serial=' . urlencode((string) $doc['serial_number']) . '#sec-verify';

        $qrSvg = (new QRCode(new QROptions([
            'outputType' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::M,
            'scale' => 4,
            'outputBase64' => true,
        ])))->render($verifyUrl);

        $html = self::renderTemplateHtml($doc, $qrSvg);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $storageDir = $app->baseDir() . '/storage/documents';
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0750, true);
        }

        $safeSerial = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $doc['serial_number']);
        $relPath = 'storage/documents/' . $safeSerial . '.pdf';
        $absPath = $app->baseDir() . '/' . $relPath;
        $pdfBytes = $dompdf->output();
        file_put_contents($absPath, $pdfBytes);

        $sha256 = hash('sha256', $pdfBytes);
        $pdo->prepare('UPDATE documents SET pdf_path = ?, pdf_sha256 = ? WHERE id = ?')
            ->execute([$relPath, $sha256, $documentId]);

        return $absPath;
    }

    public static function logRevision(PDO $pdo, int $documentId, string $actionType, ?string $reason, ?int $actedBy): void
    {
        $pdo->prepare(
            'INSERT INTO document_revisions (document_id, action_type, reason, acted_by) VALUES (?, ?, ?, ?)'
        )->execute([$documentId, $actionType, $reason, $actedBy]);
    }

    public static function logVerification(PDO $pdo, string $serial, string $status): void
    {
        $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
        $ua = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
        $pdo->prepare(
            'INSERT INTO document_verification_logs (serial_number, verification_status, requester_ip, user_agent) VALUES (?, ?, ?, ?)'
        )->execute([$serial, $status, $ip ?: null, $ua ?: null]);
    }

    private static function renderTemplateHtml(array $doc, string $qrDataUri): string
    {
        $esc = static fn (mixed $v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $statusLabel = strtoupper((string) ($doc['status'] ?? 'issued'));

        return '<!doctype html><html><head><meta charset="utf-8"><style>
          body { font-family: DejaVu Sans, sans-serif; margin: 0; padding: 36px; color: #172A45; background: #ffffff; }
          .frame { border: 6px double #172A45; padding: 32px; position: relative; }
          .header { text-align: center; border-bottom: 2px solid #D6A928; padding-bottom: 14px; margin-bottom: 24px; }
          .org { font-size: 20px; font-weight: bold; letter-spacing: 0.5px; color: #172A45; }
          .sub { font-size: 11px; color: #667085; margin-top: 4px; }
          .doc-type { text-align: center; font-size: 24px; font-weight: bold; color: #27466A; margin: 18px 0 12px; }
          .holder { text-align: center; font-size: 20px; font-weight: bold; color: #101E33; margin: 10px 0 18px; }
          .meta { width: 100%; border-collapse: collapse; margin-top: 24px; font-size: 12px; }
          .meta td { padding: 6px 8px; border-top: 1px solid #DCE2EA; }
          .qr-box { text-align: right; margin-top: 18px; }
          .qr-box img { width: 92px; height: 92px; }
          .disclaimer { font-size: 9.5px; color: #667085; margin-top: 18px; border-top: 1px solid #DCE2EA; padding-top: 8px; }
        </style></head><body><div class="frame">
          <div class="header">
            <div class="org">Yuva Shakti Education, Research &amp; Social Welfare Foundation (YSERF)</div>
            <div class="sub">Official Institutional Credential &bull; Kanpur Nagar, Uttar Pradesh</div>
          </div>
          <div class="doc-type">' . $esc($doc['document_type']) . '</div>
          <div style="text-align:center;font-size:12px;color:#667085;">This institutional record is issued to</div>
          <div class="holder">' . $esc($doc['holder_name']) . '</div>
          <table class="meta">
            <tr><td><strong>Serial Number:</strong> ' . $esc($doc['serial_number']) . '</td><td><strong>Status:</strong> ' . $esc($statusLabel) . '</td><td><strong>Issued At:</strong> ' . $esc($doc['issued_at']) . '</td></tr>
          </table>
          <div class="qr-box"><img src="' . $qrDataUri . '" alt="QR Verification"><div style="font-size:9px;color:#667085;">Scan to verify authenticity</div></div>
          <div class="disclaimer">Note: This document is issued by YSERF for institutional training, participation, or acknowledgement purposes only. It does not represent a university degree or statutory diploma unless explicitly authorised by law.</div>
        </div></body></html>';
    }
}

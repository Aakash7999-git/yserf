<?php

declare(strict_types=1);

namespace Yserf\Integrations;

use RuntimeException;

final class RazorpayClient
{
    public static function keyId(): string
    {
        return trim((string) (getenv('RAZORPAY_KEY_ID') ?: ''));
    }

    private static function keySecret(): string
    {
        return trim((string) (getenv('RAZORPAY_KEY_SECRET') ?: ''));
    }

    private static function webhookSecret(): string
    {
        return trim((string) (getenv('RAZORPAY_WEBHOOK_SECRET') ?: ''));
    }

    public static function isConfigured(): bool
    {
        return self::keyId() !== '' && self::keySecret() !== '';
    }

    public static function createOrder(int $amountPaise, string $currency, string $receiptRef, array $notes = []): array
    {
        if (!self::isConfigured()) {
            throw new RuntimeException('Razorpay merchant credentials are not configured on the server.', 503);
        }

        $payload = json_encode([
            'amount' => $amountPaise,
            'currency' => strtoupper($currency),
            'receipt' => $receiptRef,
            'notes' => $notes,
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_USERPWD => self::keyId() . ':' . self::keySecret(),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 15,
        ]);

        $responseBody = (string) curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr !== '') {
            throw new RuntimeException('Gateway connection failed: ' . $curlErr, 502);
        }

        $decoded = json_decode($responseBody, true);
        if ($httpCode < 200 || $httpCode >= 300 || !is_array($decoded) || empty($decoded['id'])) {
            throw new RuntimeException('Unable to create Razorpay payment order.', 502);
        }

        return $decoded;
    }

    public static function verifyPaymentSignature(string $razorpayOrderId, string $razorpayPaymentId, string $razorpaySignature): bool
    {
        $secret = self::keySecret();
        if ($secret === '' || $razorpayOrderId === '' || $razorpayPaymentId === '' || $razorpaySignature === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $secret);
        return hash_equals($expected, $razorpaySignature);
    }

    public static function verifyWebhookSignature(string $rawBody, string $signatureHeader): bool
    {
        $secret = self::webhookSecret();
        if ($secret === '' || $signatureHeader === '' || $rawBody === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $rawBody, $secret);
        return hash_equals($expected, $signatureHeader);
    }
}

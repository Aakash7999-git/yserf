<?php

declare(strict_types=1);

namespace Yserf\Core;

use PDO;

final class SerialAllocator
{
    public static function next(PDO $pdo, string $prefix, ?int $year = null): string
    {
        $year = $year ?? (int) date('Y');
        $prefix = strtoupper(trim($prefix));

        $ownTx = !$pdo->inTransaction();
        if ($ownTx) {
            $pdo->beginTransaction();
        }

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO document_sequences (prefix, seq_year, last_seq)
                 VALUES (?, ?, 1)
                 ON DUPLICATE KEY UPDATE last_seq = LAST_INSERT_ID(last_seq + 1)'
            );
            $stmt->execute([$prefix, $year]);

            $seqStmt = $pdo->prepare('SELECT last_seq FROM document_sequences WHERE prefix = ? AND seq_year = ?');
            $seqStmt->execute([$prefix, $year]);
            $seq = (int) $seqStmt->fetchColumn();

            if ($ownTx) {
                $pdo->commit();
            }

            return sprintf('%s-%d-%04d', $prefix, $year, $seq);
        } catch (\Throwable $e) {
            if ($ownTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function verificationToken(): string
    {
        return bin2hex(random_bytes(32));
    }
}

<?php

declare(strict_types=1);

namespace Yserf\Services;

final class AuthStatusException extends \RuntimeException
{
    private string $accountState;
    private array $context;

    public function __construct(string $message, string $accountState, array $context = [], int $code = 403)
    {
        parent::__construct($message, $code);
        $this->accountState = $accountState;
        $this->context = $context;
    }

    public function accountState(): string
    {
        return $this->accountState;
    }

    public function context(): array
    {
        return $this->context;
    }
}

<?php

declare(strict_types=1);

namespace Yserf\Middleware;

use Yserf\Core\Request;
use Yserf\Core\Response;
use Yserf\Security;

final class CsrfMiddleware
{
    public static function verify(Request $request): void
    {
        if ($request->method() !== 'POST') {
            return;
        }
        $token = (string) ($request->input('csrfToken') ?? $request->input('csrf_token') ?? '');
        if (!Security::verifyCsrfToken($token)) {
            Response::json(403, ['success' => false, 'message' => 'Security session expired. Refresh and try again.']);
        }
    }
}

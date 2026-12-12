<?php

declare(strict_types=1);

namespace Yserf\Middleware;

use Yserf\Auth;
use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Core\Response;

final class AuthMiddleware
{
    public static function requireUser(Request $request, bool $allowPasswordChangePage = false): array
    {
        $user = Auth::user();
        if ($user === null) {
            $hadSession = !empty($_COOKIE['yserf_session_hint']);
            if ($hadSession) {
                setcookie('yserf_session_hint', '', [
                    'expires' => time() - 3600,
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
            if ($request->wantsJson()) {
                Response::json(401, [
                    'success' => false,
                    'expired' => $hadSession,
                    'message' => $hadSession ? 'Your session has expired. Please sign in again.' : 'Authentication required.',
                ]);
            }
            Response::redirect(App::get()->url($hadSession ? 'account-status.php?state=expired' : 'login.php'));
        }

        if (!$allowPasswordChangePage) {
            $pdo = App::get()->pdo();
            $stmt = $pdo->prepare('SELECT must_change_password FROM users WHERE id = ? LIMIT 1');
            $stmt->execute([(int) $user['id']]);
            $mustChange = (bool) $stmt->fetchColumn();
            if ($mustChange) {
                $_SESSION['user']['must_change_password'] = true;
                if ($request->wantsJson()) {
                    Response::json(403, [
                        'success' => false,
                        'mustChangePassword' => true,
                        'redirectTo' => App::get()->url('change-password.php'),
                        'message' => 'You must change your temporary password before accessing ERP resources.',
                    ]);
                }
                Response::redirect(App::get()->url('change-password.php'));
            }
        }

        return $user;
    }
}

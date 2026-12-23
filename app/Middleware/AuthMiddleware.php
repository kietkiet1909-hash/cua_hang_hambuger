<?php
declare(strict_types=1);

final class AuthMiddleware
{
    public static function requireUser(): void
    {
        if (!currentUser()) {
            flash('error', __('auth.signin_required'));
            header('Location: ' . url('login'), true, 303);
            exit;
        }
        $stmt = Database::connection()->prepare('SELECT active, role FROM users WHERE id=? LIMIT 1');
        $stmt->execute([currentUser()['id']]);
        $account = $stmt->fetch();
        if (!$account || !(int)$account['active']) {
            unset($_SESSION['user']);
            session_regenerate_id(true);
            flash('error', __('auth.account_inactive'));
            header('Location: ' . url('login'), true, 303);
            exit;
        }
        $_SESSION['user']['role'] = $account['role'];
    }

    public static function requireAdmin(): void
    {
        self::requireUser();
        if ((currentUser()['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit(__('errors.forbidden'));
        }
    }
}

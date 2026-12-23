<?php
declare(strict_types=1);

final class AuthService
{
    public function __construct(private PDO $db, private User $users) {}

    public function login(string $email, string $password): bool
    {
        $key = hash('sha256', strtolower($email) . '|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
        $check = $this->db->prepare('SELECT attempts, last_attempt FROM login_attempts WHERE attempt_key=?');
        $check->execute([$key]);
        $attempt = $check->fetch();
        if ($attempt && (int)$attempt['attempts'] >= 5 && strtotime($attempt['last_attempt']) > time() - 900) {
            return false;
        }
        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash']) || !$user['active']) {
            $stmt = $this->db->prepare('INSERT INTO login_attempts (attempt_key, attempts, last_attempt) VALUES (?, 1, NOW()) ON DUPLICATE KEY UPDATE attempts=IF(last_attempt < NOW() - INTERVAL 15 MINUTE, 1, attempts+1), last_attempt=NOW()');
            $stmt->execute([$key]);
            return false;
        }
        $clear = $this->db->prepare('DELETE FROM login_attempts WHERE attempt_key=?');
        $clear->execute([$key]);
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role' => $user['role'],
            'language' => $user['language'],
        ];
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        if (empty($_COOKIE['site_language'])) {
            setLanguage($user['language']);
        }
        return true;
    }

    public function createResetToken(string $email): ?string
    {
        $user = $this->users->findByEmail($email);
        if (!$user) {
            return null;
        }
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE)) ON DUPLICATE KEY UPDATE token_hash=VALUES(token_hash), expires_at=VALUES(expires_at), used_at=NULL');
        $stmt->execute([$user['id'], hash('sha256', $token)]);
        return $token;
    }

    public function resetPassword(string $token, string $password): bool
    {
        $this->db->beginTransaction();
        try {
            $tokenHash = hash('sha256', $token);
            $stmt = $this->db->prepare('SELECT user_id FROM password_resets WHERE token_hash=? AND expires_at > NOW() AND used_at IS NULL LIMIT 1 FOR UPDATE');
            $stmt->execute([$tokenHash]);
            $reset = $stmt->fetch();
            if (!$reset) {
                $this->db->rollBack();
                return false;
            }
            $used = $this->db->prepare('UPDATE password_resets SET used_at=NOW() WHERE token_hash=? AND used_at IS NULL');
            $used->execute([$tokenHash]);
            if ($used->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
            $this->users->updatePassword((int)$reset['user_id'], $password);
            $this->db->commit();
            return true;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }
}

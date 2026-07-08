<?php
declare(strict_types=1);

final class User extends BaseModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? AND archived_at IS NULL LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? AND archived_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        $audit = new AuditLog();
        if (!$user) {
            $audit->record('login_failed', null, 'users', null, ['email' => $email]);
            return null;
        }
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
            $audit->record('login_locked', (int) $user['id'], 'users', (int) $user['id']);
            return null;
        }
        if (!password_verify($password, $user['password_hash'])) {
            $failed = (int) $user['failed_login_attempts'] + 1;
            $lockedUntil = $failed >= 5 ? date('Y-m-d H:i:s', strtotime('+15 minutes')) : null;
            $stmt = $this->db->prepare('UPDATE users SET failed_login_attempts = ?, locked_until = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([$failed, $lockedUntil, $user['id']]);
            $audit->record('login_failed', (int) $user['id'], 'users', (int) $user['id']);
            return null;
        }
        $stmt = $this->db->prepare('UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login_at = NOW(), updated_at = NOW() WHERE id = ?');
        $stmt->execute([$user['id']]);
        $audit->record('login', (int) $user['id'], 'users', (int) $user['id']);
        return $user;
    }

    public function changePassword(int $id, string $currentPassword, string $newPassword): bool
    {
        $user = $this->find($id);
        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $id]);
        (new AuditLog())->record('password_changed', $id, 'users', $id);
        return true;
    }
}


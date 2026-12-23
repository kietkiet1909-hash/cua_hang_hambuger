<?php
declare(strict_types=1);

final class User
{
    public function __construct(private PDO $db) {}

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $name, string $email, string $password): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password_hash, role, language) VALUES (?, ?, ?, "customer", ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), getCurrentLanguage()]);
        return (int)$this->db->lastInsertId();
    }

    public function updateProfile(int $id, string $name, string $phone, string $language): void
    {
        $stmt = $this->db->prepare('UPDATE users SET name=?, phone=?, language=? WHERE id=?');
        $stmt->execute([$name, $phone, $language, $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash=? WHERE id=?');
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function adminAll(string $search, int $limit, int $offset): array
    {
        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);
        $stmt = $this->db->prepare("SELECT id, name, email, phone, active, created_at FROM users WHERE role='customer' AND (name LIKE ? OR email LIKE ?) ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}");
        $pattern = '%' . $search . '%';
        $stmt->execute([$pattern, $pattern]);
        return $stmt->fetchAll();
    }

    public function adminCount(string $search): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role='customer' AND (name LIKE ? OR email LIKE ?)");
        $pattern = '%' . $search . '%';
        $stmt->execute([$pattern, $pattern]);
        return (int)$stmt->fetchColumn();
    }

    public function setCustomerActive(int $id, bool $active): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET active=? WHERE id=? AND role='customer'");
        $stmt->execute([$active ? 1 : 0, $id]);
        return $stmt->rowCount() === 1;
    }
}

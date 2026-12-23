<?php
declare(strict_types=1);

final class Product
{
    public function __construct(private PDO $db) {}

    public function featured(int $limit = 3): array
    {
        $stmt = $this->db->prepare('SELECT p.*, COALESCE(t.name, p.name) AS display_name, COALESCE(t.description, p.description) AS display_description FROM products p LEFT JOIN product_translations t ON t.product_id=p.id AND t.language=? WHERE p.active=1 ORDER BY p.featured DESC, p.id DESC LIMIT ?');
        $stmt->bindValue(1, getCurrentLanguage());
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function all(string $search = '', string $category = '', int $limit = 12, int $offset = 0): array
    {
        $sql = 'SELECT p.*, COALESCE(t.name, p.name) AS display_name, COALESCE(t.description, p.description) AS display_description FROM products p LEFT JOIN product_translations t ON t.product_id=p.id AND t.language=? WHERE p.active=1';
        $params = [getCurrentLanguage()];
        if ($search !== '') {
            $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR t.name LIKE ? OR t.description LIKE ?)';
            array_push($params, ...array_fill(0, 4, '%' . $search . '%'));
        }
        if ($category !== '' && in_array($category, ['burgers', 'sides', 'drinks'], true)) {
            $sql .= ' AND p.category=?';
            $params[] = $category;
        }
        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);
        $sql .= " ORDER BY p.category, p.featured DESC, p.name LIMIT {$limit} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(string $search = '', string $category = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM products p LEFT JOIN product_translations t ON t.product_id=p.id AND t.language=? WHERE p.active=1';
        $params = [getCurrentLanguage()];
        if ($search !== '') {
            $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR t.name LIKE ? OR t.description LIKE ?)';
            array_push($params, ...array_fill(0, 4, '%' . $search . '%'));
        }
        if ($category !== '' && in_array($category, ['burgers', 'sides', 'drinks'], true)) {
            $sql .= ' AND p.category=?';
            $params[] = $category;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT p.*, COALESCE(t.name, p.name) AS display_name, COALESCE(t.description, p.description) AS display_description FROM products p LEFT JOIN product_translations t ON t.product_id=p.id AND t.language=? WHERE p.id=?');
        $stmt->execute([getCurrentLanguage(), $id]);
        return $stmt->fetch() ?: null;
    }

    public function adminAll(string $search = '', int $limit = 15, int $offset = 0): array
    {
        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);
        $stmt = $this->db->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC LIMIT {$limit} OFFSET {$offset}");
        $stmt->execute(['%' . $search . '%']);
        return $stmt->fetchAll();
    }

    public function adminCount(string $search = ''): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE name LIKE ?');
        $stmt->execute(['%' . $search . '%']);
        return (int)$stmt->fetchColumn();
    }
    public function save(array $data): int
    {
        if (!empty($data['id'])) {
            $stmt = $this->db->prepare('UPDATE products SET name=?, description=?, price=?, category=?, image=?, featured=?, active=? WHERE id=?');
            $stmt->execute([$data['name'], $data['description'], $data['price'], $data['category'], $data['image'], $data['featured'], $data['active'], $data['id']]);
            return (int)$data['id'];
        }
        $stmt = $this->db->prepare('INSERT INTO products (name, description, price, category, image, featured, active) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$data['name'], $data['description'], $data['price'], $data['category'], $data['image'], $data['featured'], $data['active']]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id=?');
        $stmt->execute([$id]);
    }
}

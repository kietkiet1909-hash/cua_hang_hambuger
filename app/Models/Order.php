<?php
declare(strict_types=1);

final class Order
{
    public function __construct(private PDO $db) {}

    public function recent(int $limit = 6, int $offset = 0): array
    {
        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);
        return $this->db->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}")->fetchAll();
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }

    public function revenue(): float
    {
        return (float)$this->db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='completed'")->fetchColumn();
    }

    public function create(array $customer, array $cart): int
    {
        $this->db->beginTransaction();
        try {
            $total = 0;
            $lines = [];
            $productStmt = $this->db->prepare('SELECT id, name, price FROM products WHERE id=? AND active=1 FOR UPDATE');
            $translationStmt = $this->db->prepare('SELECT name FROM product_translations WHERE product_id=? AND language=? LIMIT 1');
            foreach ($cart as $productId => $quantity) {
                $productStmt->execute([(int)$productId]);
                $product = $productStmt->fetch();
                if (!$product) {
                    throw new DomainException(__('order.unavailable'));
                }
                $translationStmt->execute([(int)$productId, getCurrentLanguage()]);
                $product['display_name'] = $translationStmt->fetchColumn() ?: $product['name'];
                $quantity = max(1, min(20, (int)$quantity));
                $unitPrice = (int)$product['price'];
                $lineTotal = $unitPrice * $quantity;
                $total += $lineTotal;
                $lines[] = [$product, $quantity, $unitPrice, $lineTotal];
            }
            if (!$lines) {
                throw new DomainException(__('cart.empty_checkout'));
            }
            $stmt = $this->db->prepare('INSERT INTO orders (user_id, customer_name, email, phone, note, total, status, language) VALUES (?, ?, ?, ?, ?, ?, "pending", ?)');
            $stmt->execute([currentUser()['id'] ?? null, $customer['name'], $customer['email'], $customer['phone'], $customer['note'], $total, getCurrentLanguage()]);
            $orderId = (int)$this->db->lastInsertId();
            $itemStmt = $this->db->prepare('INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($lines as [$product, $quantity, $unitPrice, $lineTotal]) {
                $itemStmt->execute([$orderId, $product['id'], $product['display_name'], $quantity, $unitPrice, $lineTotal]);
            }
            $this->db->commit();
            return $orderId;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id=?');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if ($order) {
            $items = $this->db->prepare('SELECT * FROM order_items WHERE order_id=?');
            $items->execute([$id]);
            $order['items'] = $items->fetchAll();
        }
        return $order ?: null;
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE orders SET status=? WHERE id=?');
        $stmt->execute([$status, $id]);
    }
}

<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class PdoReportsRepository implements ReportsRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listCustomers(): array
    {
        return $this->pdo->query('SELECT id, name, email FROM customers ORDER BY id')->fetchAll();
    }

    public function ordersByCustomer(int $customerId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, status, total_cents, created_at FROM orders
             WHERE customer_id = :customer_id ORDER BY created_at DESC'
        );
        $stmt->execute(['customer_id' => $customerId]);

        return $stmt->fetchAll();
    }

    public function totalSpentByCustomer(int $customerId): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COALESCE(SUM(total_cents), 0) AS total FROM orders WHERE customer_id = :customer_id'
        );
        $stmt->execute(['customer_id' => $customerId]);

        return (int) $stmt->fetchColumn();
    }

    public function orderCountByCustomer(int $customerId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM orders WHERE customer_id = :customer_id');
        $stmt->execute(['customer_id' => $customerId]);

        return (int) $stmt->fetchColumn();
    }

    public function customersWithoutOrders(): array
    {
        return $this->pdo->query(
            'SELECT c.id, c.name, c.email
             FROM customers c
             LEFT JOIN orders o ON o.customer_id = c.id
             WHERE o.id IS NULL'
        )->fetchAll();
    }

    public function topCustomersByTurnover(int $limit = 5): array
    {
        // LIMIT не везде можно передать как обычный bind-параметр,
        // поэтому число явно приводим к int и подставляем — это безопасно,
        // так как значение гарантированно целое, а не произвольная строка.
        $limit = max(1, $limit);

        return $this->pdo->query(
            "SELECT c.id, c.name, COUNT(o.id) AS total_orders, COALESCE(SUM(o.total_cents), 0) AS total_spent_cents
             FROM customers c
             LEFT JOIN orders o ON o.customer_id = c.id
             GROUP BY c.id, c.name
             ORDER BY total_spent_cents DESC
             LIMIT {$limit}"
        )->fetchAll();
    }
}

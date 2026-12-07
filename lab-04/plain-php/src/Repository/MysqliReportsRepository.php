<?php

declare(strict_types=1);

namespace App\Repository;

use mysqli;

final class MysqliReportsRepository implements ReportsRepositoryInterface
{
    public function __construct(private readonly mysqli $mysqli)
    {
    }

    public function listCustomers(): array
    {
        return $this->mysqli->query('SELECT id, name, email FROM customers ORDER BY id')->fetch_all(MYSQLI_ASSOC);
    }

    public function ordersByCustomer(int $customerId): array
    {
        $stmt = $this->mysqli->prepare(
            'SELECT id, status, total_cents, created_at FROM orders
             WHERE customer_id = ? ORDER BY created_at DESC'
        );
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    public function totalSpentByCustomer(int $customerId): int
    {
        $stmt = $this->mysqli->prepare(
            'SELECT COALESCE(SUM(total_cents), 0) AS total FROM orders WHERE customer_id = ?'
        );
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return (int) $row['total'];
    }

    public function orderCountByCustomer(int $customerId): int
    {
        $stmt = $this->mysqli->prepare('SELECT COUNT(*) AS total FROM orders WHERE customer_id = ?');
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return (int) $row['total'];
    }

    public function customersWithoutOrders(): array
    {
        return $this->mysqli->query(
            'SELECT c.id, c.name, c.email
             FROM customers c
             LEFT JOIN orders o ON o.customer_id = c.id
             WHERE o.id IS NULL'
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function topCustomersByTurnover(int $limit = 5): array
    {
        $limit = max(1, $limit);

        $stmt = $this->mysqli->prepare(
            'SELECT c.id, c.name, COUNT(o.id) AS total_orders, COALESCE(SUM(o.total_cents), 0) AS total_spent_cents
             FROM customers c
             LEFT JOIN orders o ON o.customer_id = c.id
             GROUP BY c.id, c.name
             ORDER BY total_spent_cents DESC
             LIMIT ?'
        );
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }
}

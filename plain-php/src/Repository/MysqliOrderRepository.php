<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Order;
use App\Domain\OrderItem;
use DateTimeImmutable;
use mysqli;
use Throwable;

final class MysqliOrderRepository implements OrderRepositoryInterface
{
    public function __construct(private readonly mysqli $mysqli)
    {
    }

    public function createWithItems(int $customerId, array $items): Order
    {
        if ($items === []) {
            throw new RepositoryException('Заказ должен содержать хотя бы одну позицию.');
        }

        $totalCents = array_sum(array_map(
            static fn (array $item): int => $item['quantity'] * $item['price_cents'],
            $items,
        ));

        $this->mysqli->begin_transaction();

        try {
            $orderStmt = $this->mysqli->prepare(
                'INSERT INTO orders (customer_id, status, total_cents) VALUES (?, ?, ?)'
            );
            $status = 'new';
            $orderStmt->bind_param('isi', $customerId, $status, $totalCents);
            $orderStmt->execute();
            $orderId = (int) $this->mysqli->insert_id;
            $orderStmt->close();

            $itemStmt = $this->mysqli->prepare(
                'INSERT INTO order_items (order_id, title, quantity, price_cents) VALUES (?, ?, ?, ?)'
            );

            foreach ($items as $item) {
                $title = $item['title'];
                $quantity = $item['quantity'];
                $priceCents = $item['price_cents'];
                $itemStmt->bind_param('isii', $orderId, $title, $quantity, $priceCents);
                $itemStmt->execute();
            }
            $itemStmt->close();

            $this->mysqli->commit();
        } catch (Throwable $e) {
            // Любая ошибка на любой позиции — откат всего заказа целиком.
            $this->mysqli->rollback();

            throw new RepositoryException('Не удалось создать заказ, изменения отменены.', 0, $e);
        }

        return $this->find($orderId) ?? throw new RepositoryException('Заказ не найден после создания.');
    }

    public function find(int $id): ?Order
    {
        $orderStmt = $this->mysqli->prepare(
            'SELECT id, customer_id, status, total_cents, created_at FROM orders WHERE id = ?'
        );
        $orderStmt->bind_param('i', $id);
        $orderStmt->execute();
        $orderRow = $orderStmt->get_result()->fetch_assoc();
        $orderStmt->close();

        if ($orderRow === null) {
            return null;
        }

        $itemsStmt = $this->mysqli->prepare(
            'SELECT id, order_id, title, quantity, price_cents FROM order_items WHERE order_id = ?'
        );
        $itemsStmt->bind_param('i', $id);
        $itemsStmt->execute();

        $items = [];
        foreach ($itemsStmt->get_result() as $row) {
            $items[] = new OrderItem(
                id: (int) $row['id'],
                orderId: (int) $row['order_id'],
                title: (string) $row['title'],
                quantity: (int) $row['quantity'],
                priceCents: (int) $row['price_cents'],
            );
        }
        $itemsStmt->close();

        return new Order(
            id: (int) $orderRow['id'],
            customerId: (int) $orderRow['customer_id'],
            status: (string) $orderRow['status'],
            totalCents: (int) $orderRow['total_cents'],
            createdAt: new DateTimeImmutable((string) $orderRow['created_at']),
            items: $items,
        );
    }
}

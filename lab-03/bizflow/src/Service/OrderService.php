<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\OrderStatus;

final class OrderService
{
    /**
     * @return list<array<string, mixed>>
     */
    public function findAll(?OrderStatus $status = null): array
    {
        $result = [];

        foreach ($this->rows() as $row) {
            if ($status === null || $row['status'] === $status) {
                $result[] = $this->present($row);
            }
        }

        return $result;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        foreach ($this->rows() as $row) {
            if ($row['id'] === $id) {
                return $this->present($row);
            }
        }

        return null;
    }

    /**
     * @return array<string, int>
     */
    public function countByStatus(): array
    {
        $counts = [];

        foreach (OrderStatus::cases() as $case) {
            $counts[$case->value] = 0;
        }

        foreach ($this->rows() as $row) {
            $counts[$row['status']->value]++;
        }

        return $counts;
    }

    public function totalRevenueCents(): int
    {
        return array_sum(array_column($this->rows(), 'total_cents'));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function rows(): array
    {
        return [
            ['id' => 1, 'customer_id' => 1, 'title' => 'Худи оверсайз с вышивкой', 'quantity' => 2, 'status' => OrderStatus::InProduction, 'total_cents' => 900000],
            ['id' => 2, 'customer_id' => 1, 'title' => 'Футболка с принтом по эскизу клиента', 'quantity' => 5, 'status' => OrderStatus::Accepted, 'total_cents' => 800000],
            ['id' => 3, 'customer_id' => 2, 'title' => 'Комплект рабочей одежды с логотипом', 'quantity' => 10, 'status' => OrderStatus::QualityCheck, 'total_cents' => 6200000],
            ['id' => 4, 'customer_id' => 3, 'title' => 'Платье по меркам', 'quantity' => 1, 'status' => OrderStatus::Ready, 'total_cents' => 1250000],
            ['id' => 5, 'customer_id' => 3, 'title' => 'Брюки карго', 'quantity' => 1, 'status' => OrderStatus::Shipped, 'total_cents' => 540000],
            ['id' => 6, 'customer_id' => 4, 'title' => 'Свитшоты с принтом для команды', 'quantity' => 20, 'status' => OrderStatus::InProduction, 'total_cents' => 5800000],
            ['id' => 7, 'customer_id' => 5, 'title' => 'Джинсовая куртка с вышивкой', 'quantity' => 1, 'status' => OrderStatus::Accepted, 'total_cents' => 980000],
            ['id' => 8, 'customer_id' => 2, 'title' => 'Шопперы с логотипом', 'quantity' => 50, 'status' => OrderStatus::Shipped, 'total_cents' => 2250000],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function present(array $row): array
    {
        /** @var OrderStatus $status */
        $status = $row['status'];

        return [
            'id' => $row['id'],
            'customer_id' => $row['customer_id'],
            'title' => $row['title'],
            'quantity' => $row['quantity'],
            'status' => $status->value,
            'status_label' => $status->label(),
            'total_cents' => $row['total_cents'],
        ];
    }
}

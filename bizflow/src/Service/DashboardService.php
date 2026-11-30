<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\OrderStatus;

final class DashboardService
{
    public function __construct(
        private readonly CustomerService $customers,
        private readonly OrderService $orders,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $byStatus = $this->orders->countByStatus();
        $total = array_sum($byStatus);

        $stages = [];

        foreach (OrderStatus::cases() as $status) {
            $count = $byStatus[$status->value] ?? 0;

            $stages[] = [
                'value' => $status->value,
                'label' => $status->label(),
                'count' => $count,
                'percent' => $total > 0 ? (int) round($count / $total * 100) : 0,
            ];
        }

        return [
            'customers_total' => count($this->customers->findAll()),
            'orders_total' => $total,
            'orders_by_status' => $byStatus,
            'stages' => $stages,
            'revenue_cents' => $this->orders->totalRevenueCents(),
        ];
    }
}

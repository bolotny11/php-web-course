<?php

declare(strict_types=1);

namespace App\Service;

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
        return [
            'customers_total' => count($this->customers->findAll()),
            'orders_total' => count($this->orders->findAll()),
            'orders_by_status' => $this->orders->countByStatus(),
            'revenue_cents' => $this->orders->totalRevenueCents(),
        ];
    }
}

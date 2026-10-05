<?php

declare(strict_types=1);

namespace App\Repository;

interface ReportsRepositoryInterface
{
    /** @return array<int, array{id:int,name:string,email:string}> */
    public function listCustomers(): array;

    /** @return array<int, array{id:int,status:string,total_cents:int,created_at:string}> */
    public function ordersByCustomer(int $customerId): array;

    public function totalSpentByCustomer(int $customerId): int;

    public function orderCountByCustomer(int $customerId): int;

    /** @return array<int, array{id:int,name:string,email:string}> */
    public function customersWithoutOrders(): array;

    /** @return array<int, array{id:int,name:string,total_orders:int,total_spent_cents:int}> */
    public function topCustomersByTurnover(int $limit = 5): array;
}

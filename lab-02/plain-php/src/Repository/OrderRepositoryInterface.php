<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Order;

interface OrderRepositoryInterface
{
    /**
     * Создаёт заказ и все его позиции в одной транзакции.
     * При ошибке любой вставки — полный rollback.
     *
     * @param array<int, array{title:string, quantity:int, price_cents:int}> $items
     */
    public function createWithItems(int $customerId, array $items): Order;

    public function find(int $id): ?Order;
}

<?php

declare(strict_types=1);

namespace App\Domain;

final class OrderItem
{
    public function __construct(
        public readonly int $id,
        public readonly int $orderId,
        public readonly string $title,
        public readonly int $quantity,
        public readonly int $priceCents,
    ) {
    }

    /** @return array{id:int,order_id:int,title:string,quantity:int,price_cents:int} */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->orderId,
            'title' => $this->title,
            'quantity' => $this->quantity,
            'price_cents' => $this->priceCents,
        ];
    }
}

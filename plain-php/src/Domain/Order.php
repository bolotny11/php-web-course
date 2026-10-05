<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;

final class Order
{
    /**
     * @param OrderItem[] $items
     */
    public function __construct(
        public readonly int $id,
        public readonly int $customerId,
        public readonly string $status,
        public readonly int $totalCents,
        public readonly DateTimeImmutable $createdAt,
        public readonly array $items = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'status' => $this->status,
            'total_cents' => $this->totalCents,
            'created_at' => $this->createdAt->format(DateTimeImmutable::ATOM),
            'items' => array_map(static fn (OrderItem $item): array => $item->toArray(), $this->items),
        ];
    }
}

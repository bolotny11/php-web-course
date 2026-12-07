<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;

final class Quote
{
    public function __construct(
        private readonly int $quantity,
        private readonly Money $price,
        private readonly int $discountPercent,
        private readonly Money $subtotal,
        private readonly Money $discountAmount,
        private readonly Money $total,
        private readonly DateTimeImmutable $createdAt
    ) {
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): Money
    {
        return $this->price;
    }

    public function getDiscountPercent(): int
    {
        return $this->discountPercent;
    }

    public function getSubtotal(): Money
    {
        return $this->subtotal;
    }

    public function getDiscountAmount(): Money
    {
        return $this->discountAmount;
    }

    public function getTotal(): Money
    {
        return $this->total;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
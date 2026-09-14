<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\Money;
use App\Domain\Quote;
use DateTimeImmutable;
use InvalidArgumentException;

final class QuoteCalculator
{
    public function calculate(
        int $quantity,
        int $priceKopecks,
        int $discountPercent
    ): Quote {
        if ($quantity <= 0) {
            throw new InvalidArgumentException(
                'Quantity must be greater than zero.'
            );
        }

        if ($priceKopecks <= 0) {
            throw new InvalidArgumentException(
                'Price must be greater than zero.'
            );
        }

        if ($discountPercent < 0 || $discountPercent > 50) {
            throw new InvalidArgumentException(
                'Discount must be between 0 and 50 percent.'
            );
        }

        $price = new Money($priceKopecks);

        $subtotalKopecks = $quantity * $priceKopecks;

        $discountAmountKopecks = intdiv(
            $subtotalKopecks * $discountPercent + 50,
            100
        );

        $totalKopecks = $subtotalKopecks - $discountAmountKopecks;

        return new Quote(
            quantity: $quantity,
            price: $price,
            discountPercent: $discountPercent,
            subtotal: new Money($subtotalKopecks),
            discountAmount: new Money($discountAmountKopecks),
            total: new Money($totalKopecks),
            createdAt: new DateTimeImmutable()
        );
    }
}
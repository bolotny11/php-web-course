<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

final class Money
{
    public function __construct(
        private readonly int $kopecks
    ) {
        if ($kopecks < 0) {
            throw new InvalidArgumentException(
                'Money amount cannot be negative.'
            );
        }
    }

    public function getKopecks(): int
    {
        return $this->kopecks;
    }

    public function format(): string
    {
        return number_format(
            $this->kopecks / 100,
            2,
            ',',
            ' '
        ) . ' ₽';
    }
}
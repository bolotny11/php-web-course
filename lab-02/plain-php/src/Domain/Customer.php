<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;

final class Customer
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly DateTimeImmutable $createdAt,
    ) {
    }

    /** @return array{id:int,name:string,email:string,created_at:string} */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'created_at' => $this->createdAt->format(DateTimeImmutable::ATOM),
        ];
    }
}

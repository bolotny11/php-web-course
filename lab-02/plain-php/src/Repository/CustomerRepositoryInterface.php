<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Customer;

interface CustomerRepositoryInterface
{
    public function find(int $id): ?Customer;

    /** @return Customer[] */
    public function findAll(): array;

    public function findByEmail(string $email): ?Customer;

    public function create(string $name, string $email): Customer;

    public function update(int $id, string $name, string $email): void;

    public function delete(int $id): void;
}

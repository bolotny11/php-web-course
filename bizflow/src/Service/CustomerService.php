<?php

declare(strict_types=1);

namespace App\Service;

final class CustomerService
{
    /**
     * @return list<array{id: int, name: string, email: string, city: string}>
     */
    public function findAll(): array
    {
        return [
            ['id' => 1, 'name' => 'Анна Смирнова', 'email' => 'anna@example.com', 'city' => 'Москва'],
            ['id' => 2, 'name' => 'Дмитрий Орлов', 'email' => 'dmitry@example.com', 'city' => 'Санкт-Петербург'],
            ['id' => 3, 'name' => 'Мария Белова', 'email' => 'maria@example.com', 'city' => 'Казань'],
            ['id' => 4, 'name' => 'Студия «Контур»', 'email' => 'contour@example.com', 'city' => 'Екатеринбург'],
            ['id' => 5, 'name' => 'Сергей Волков', 'email' => 'sergey@example.com', 'city' => 'Новосибирск'],
        ];
    }

    /**
     * @return array{id: int, name: string, email: string, city: string}|null
     */
    public function find(int $id): ?array
    {
        foreach ($this->findAll() as $customer) {
            if ($customer['id'] === $id) {
                return $customer;
            }
        }

        return null;
    }
}

<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Customer;
use DateTimeImmutable;
use mysqli;
use mysqli_sql_exception;

final class MysqliCustomerRepository implements CustomerRepositoryInterface
{
    public function __construct(private readonly mysqli $mysqli)
    {
    }

    public function find(int $id): ?Customer
    {
        $stmt = $this->mysqli->prepare('SELECT id, name, email, created_at FROM customers WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row === null ? null : $this->hydrate($row);
    }

    public function findAll(): array
    {
        $result = $this->mysqli->query('SELECT id, name, email, created_at FROM customers ORDER BY id');

        $customers = [];
        foreach ($result as $row) {
            $customers[] = $this->hydrate($row);
        }

        return $customers;
    }

    public function findByEmail(string $email): ?Customer
    {
        // "?" — плейсхолдер; bind_param передаёт значение отдельно от
        // текста запроса, поэтому "' OR 1=1 --" останется просто строкой.
        $stmt = $this->mysqli->prepare('SELECT id, name, email, created_at FROM customers WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row === null ? null : $this->hydrate($row);
    }

    public function create(string $name, string $email): Customer
    {
        try {
            $stmt = $this->mysqli->prepare('INSERT INTO customers (name, email) VALUES (?, ?)');
            $stmt->bind_param('ss', $name, $email);
            $stmt->execute();
            $id = (int) $this->mysqli->insert_id;
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            throw new RepositoryException('Не удалось создать клиента.', 0, $e);
        }

        return $this->find($id) ?? throw new RepositoryException('Клиент не найден после создания.');
    }

    public function update(int $id, string $name, string $email): void
    {
        try {
            $stmt = $this->mysqli->prepare('UPDATE customers SET name = ?, email = ? WHERE id = ?');
            $stmt->bind_param('ssi', $name, $email, $id);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            throw new RepositoryException('Не удалось обновить клиента.', 0, $e);
        }
    }

    public function delete(int $id): void
    {
        try {
            $stmt = $this->mysqli->prepare('DELETE FROM customers WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            throw new RepositoryException('Не удалось удалить клиента.', 0, $e);
        }
    }

    private function hydrate(array $row): Customer
    {
        return new Customer(
            id: (int) $row['id'],
            name: (string) $row['name'],
            email: (string) $row['email'],
            createdAt: new DateTimeImmutable((string) $row['created_at']),
        );
    }
}

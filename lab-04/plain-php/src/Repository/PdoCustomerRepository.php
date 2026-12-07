<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Customer;
use DateTimeImmutable;
use PDO;
use PDOException;

final class PdoCustomerRepository implements CustomerRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function find(int $id): ?Customer
    {
        $stmt = $this->pdo->prepare('SELECT id, name, email, created_at FROM customers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $this->hydrate($row);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT id, name, email, created_at FROM customers ORDER BY id');

        return array_map($this->hydrate(...), $stmt->fetchAll());
    }

    public function findByEmail(string $email): ?Customer
    {
        // :email передаётся отдельно от текста запроса, поэтому строка
        // "' OR 1=1 --" останется обычным значением, а не частью SQL.
        $stmt = $this->pdo->prepare('SELECT id, name, email, created_at FROM customers WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row === false ? null : $this->hydrate($row);
    }

    public function create(string $name, string $email): Customer
    {
        try {
            $stmt = $this->pdo->prepare('INSERT INTO customers (name, email) VALUES (:name, :email)');
            $stmt->execute(['name' => $name, 'email' => $email]);
            $id = (int) $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            throw new RepositoryException('Не удалось создать клиента.', 0, $e);
        }

        return $this->find($id) ?? throw new RepositoryException('Клиент не найден после создания.');
    }

    public function update(int $id, string $name, string $email): void
    {
        try {
            $stmt = $this->pdo->prepare('UPDATE customers SET name = :name, email = :email WHERE id = :id');
            $stmt->execute(['name' => $name, 'email' => $email, 'id' => $id]);
        } catch (PDOException $e) {
            throw new RepositoryException('Не удалось обновить клиента.', 0, $e);
        }
    }

    public function delete(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM customers WHERE id = :id');
            $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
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

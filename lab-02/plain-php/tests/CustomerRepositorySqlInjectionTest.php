<?php

declare(strict_types=1);

namespace Tests;

use App\Repository\PdoCustomerRepository;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Использует SQLite в памяти вместо реального MySQL — тестируется тот же
 * PDO-код репозитория (PdoCustomerRepository), просто без внешней БД.
 * Так тест можно запускать в CI без настройки MySQL.
 */
final class CustomerRepositorySqlInjectionTest extends TestCase
{
    private PdoCustomerRepository $repository;

    protected function setUp(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec(
            'CREATE TABLE customers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )'
        );

        $pdo->exec(
            "INSERT INTO customers (name, email) VALUES
                ('Иван Иванов', 'ivan@example.com'),
                ('Петр Петров', 'petr@example.com'),
                ('Анна Сидорова', 'anna@example.com')"
        );

        $this->repository = new PdoCustomerRepository($pdo);
    }

    public function testInjectionStringIsTreatedAsPlainValue(): void
    {
        $result = $this->repository->findByEmail("' OR 1=1 --");

        // Если бы строка стала частью SQL, запрос вернул бы первую строку
        // таблицы. Правильное поведение — не найти ничего.
        $this->assertNull($result);
    }

    public function testNormalLookupStillWorks(): void
    {
        $result = $this->repository->findByEmail('ivan@example.com');

        $this->assertNotNull($result);
        $this->assertSame('ivan@example.com', $result->email);
    }

    public function testFindAllStillReturnsOnlyRealCustomers(): void
    {
        $this->assertCount(3, $this->repository->findAll());
    }
}

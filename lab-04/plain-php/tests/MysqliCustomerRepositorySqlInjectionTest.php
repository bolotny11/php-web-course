<?php

declare(strict_types=1);

namespace Tests;

use App\Repository\MysqliCustomerRepository;
use mysqli;
use PHPUnit\Framework\TestCase;

/**
 * Тот же сценарий, что и для PDO, но против настоящего MySQL через mysqli.
 * Требует реальную БД, поэтому пропускается, если переменные окружения
 * TEST_MYSQL_* не заданы (например, в песочнице без MySQL).
 *
 * Запуск:
 *   TEST_MYSQL_HOST=127.0.0.1 TEST_MYSQL_DB=bizflow \
 *   TEST_MYSQL_USER=bizflow_user TEST_MYSQL_PASS=changeme \
 *   vendor/bin/phpunit tests/MysqliCustomerRepositorySqlInjectionTest.php
 */
final class MysqliCustomerRepositorySqlInjectionTest extends TestCase
{
    private ?mysqli $mysqli = null;

    protected function setUp(): void
    {
        $host = getenv('TEST_MYSQL_HOST');

        if ($host === false) {
            $this->markTestSkipped(
                'Установите TEST_MYSQL_HOST/_DB/_USER/_PASS, чтобы запустить тест на реальном MySQL.'
            );
        }

        $this->mysqli = new mysqli(
            $host,
            (string) getenv('TEST_MYSQL_USER'),
            (string) getenv('TEST_MYSQL_PASS'),
            (string) getenv('TEST_MYSQL_DB'),
        );
    }

    public function testInjectionStringIsTreatedAsPlainValue(): void
    {
        $repository = new MysqliCustomerRepository($this->mysqli);

        $this->assertNull($repository->findByEmail("' OR 1=1 --"));
    }

    protected function tearDown(): void
    {
        $this->mysqli?->close();
    }
}

<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class AppWebTestCase extends WebTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetCustomers();
    }

    protected function tearDown(): void
    {
        $this->resetCustomers();
        parent::tearDown();
    }

    /**
     * Файл с клиентами окружения test удаляется,
     * чтобы тесты не влияли друг на друга.
     */
    private function resetCustomers(): void
    {
        $file = dirname(__DIR__) . '/var/customers_test.json';

        if (is_file($file)) {
            unlink($file);
        }
    }
}

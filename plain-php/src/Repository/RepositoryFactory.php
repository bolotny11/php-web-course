<?php

declare(strict_types=1);

namespace App\Repository;

use App\Config\Env;
use App\Database\MysqliConnectionFactory;
use App\Database\PdoConnectionFactory;

final class RepositoryFactory
{
    public static function customerRepository(): CustomerRepositoryInterface
    {
        return self::driver() === 'mysqli'
            ? new MysqliCustomerRepository(MysqliConnectionFactory::create())
            : new PdoCustomerRepository(PdoConnectionFactory::create());
    }

    public static function orderRepository(): OrderRepositoryInterface
    {
        return self::driver() === 'mysqli'
            ? new MysqliOrderRepository(MysqliConnectionFactory::create())
            : new PdoOrderRepository(PdoConnectionFactory::create());
    }

    public static function reportsRepository(): ReportsRepositoryInterface
    {
        return self::driver() === 'mysqli'
            ? new MysqliReportsRepository(MysqliConnectionFactory::create())
            : new PdoReportsRepository(PdoConnectionFactory::create());
    }

    private static function driver(): string
    {
        $driver = strtolower(Env::get('DB_DRIVER', 'pdo') ?? 'pdo');

        return in_array($driver, ['pdo', 'mysqli'], true) ? $driver : 'pdo';
    }
}

<?php

declare(strict_types=1);

namespace App\Database;

use App\Config\Env;
use mysqli;
use mysqli_sql_exception;

final class MysqliConnectionFactory
{
    private static ?mysqli $instance = null;

    public static function create(): mysqli
    {
        if (self::$instance instanceof mysqli) {
            return self::$instance;
        }

        $host = Env::required('DB_HOST');
        $port = (int) Env::get('DB_PORT', '3306');
        $name = Env::required('DB_NAME');
        $user = Env::required('DB_USER');
        $pass = Env::get('DB_PASS', '');

        // Заставляет mysqli бросать исключения вместо E_WARNING —
        // так ошибки нельзя случайно "проглотить" и они не утекут в вывод.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $connection = new mysqli($host, $user, $pass, $name, $port);
            $connection->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            throw new \RuntimeException('Не удалось подключиться к базе данных.', 0, $e);
        }

        self::$instance = $connection;

        return self::$instance;
    }
}

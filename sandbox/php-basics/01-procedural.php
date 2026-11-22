<?php

declare(strict_types=1);

$appName = 'BizFlow';
$maxCustomers = 100;
$isDebug = true;

echo $appName . PHP_EOL;

$customers = [
    [
        'id' => 1,
        'name' => 'Иван Иванов',
        'email' => 'ivan@example.com',
    ],
    [
        'id' => 2,
        'name' => 'Анна Смирнова',
        'email' => 'anna@example.com',
    ],
];

foreach ($customers as $customer) {
    echo $customer['id'] . ': ' . $customer['name'] . PHP_EOL;
}

function findCustomerById(array $customers, int $id): ?array
{
    foreach ($customers as $customer) {
        if ($customer['id'] === $id) {
            return $customer;
        }
    }

    return null;
}

$customer = findCustomerById($customers, 2);

if ($customer === null) {
    echo 'Клиент не найден' . PHP_EOL;
} else {
    echo $customer['name'] . PHP_EOL;
}

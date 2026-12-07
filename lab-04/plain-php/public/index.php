<?php

declare(strict_types=1);

use App\Config\Env;
use App\Controller\CustomerController;
use App\Controller\OrderController;
use App\Controller\QuoteController;
use App\Http\Request;
use App\Http\Response;
use App\Repository\RepositoryFactory;
use App\Service\QuoteCalculator;

require_once __DIR__ . '/../vendor/autoload.php';

Env::load(__DIR__ . '/../.env');

$request = Request::fromGlobals();
$method = $request->getMethod();
$path = $request->getPath();

$customerIdMatches = [];
$isCustomerIdRoute = preg_match('#^/customers/(\d+)$#', $path, $customerIdMatches) === 1;

try {
    $response = match (true) {
        $method === 'GET' && $path === '/' => Response::html(renderHomePage()),

        $method === 'GET' && $path === '/health' => Response::json([
            'status' => 'ok',
            'php' => PHP_VERSION,
            'time' => (new DateTimeImmutable())->format(
                DateTimeInterface::ATOM
            ),
        ]),

        $method === 'GET' && $path === '/about' => Response::html(renderAboutPage()),

        $method === 'GET' && $path === '/quote' => (
            new QuoteController(new QuoteCalculator())
        )->calculate($request),

        $method === 'GET' && $path === '/customers' => (
            new CustomerController(RepositoryFactory::customerRepository())
        )->index(),

        $method === 'GET' && $isCustomerIdRoute => (
            new CustomerController(RepositoryFactory::customerRepository())
        )->show((int) $customerIdMatches[1]),

        $method === 'POST' && $path === '/customers' => (
            new CustomerController(RepositoryFactory::customerRepository())
        )->store(json_decode(file_get_contents('php://input') ?: '[]', true) ?? []),

        $method === 'POST' && $path === '/orders' => (
            new OrderController(RepositoryFactory::orderRepository())
        )->store(json_decode(file_get_contents('php://input') ?: '[]', true) ?? []),

        in_array($path, ['/', '/health', '/about', '/quote', '/customers', '/orders'], true)
            || $isCustomerIdRoute => Response::html('<h1>405 Method Not Allowed</h1>', 405),

        default => Response::html(
            '<h1>404 Not Found</h1><p>Страница не найдена.</p>',
            404
        ),
    };

    $response->send();
} catch (Throwable $exception) {
    $response = Response::html(
        '<h1>500 Internal Server Error</h1>'
        . '<p>Внутренняя ошибка сервера.</p>',
        500
    );

    $response->send();
}

function renderHomePage(): string
{
    return <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP Web Course</title>
</head>
<body>
    <h1>PHP Web Course</h1>

    <p>Простое PHP-приложение без фреймворка.</p>

    <ul>
        <li><a href="/health">Health check</a></li>
        <li><a href="/about">About</a></li>
        <li>
            <a href="/quote?qty=10&price=1250&discount=7">
                Example quote
            </a>
        </li>
        <li><a href="/customers">Customers</a></li>
    </ul>
</body>
</html>
HTML;
}

function renderAboutPage(): string
{
    return <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>About</title>
</head>
<body>
    <h1>About</h1>

    <p>
        Учебное PHP-приложение без использования фреймворка.
    </p>

    <p>
        Используются PHP 8.4+, Composer, PSR-4 и ООП.
    </p>
</body>
</html>
HTML;
}

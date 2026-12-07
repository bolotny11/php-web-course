<?php

declare(strict_types=1);

use App\Controller\QuoteController;
use App\Http\Request;
use App\Http\Response;
use App\Service\QuoteCalculator;

require_once __DIR__ . '/../vendor/autoload.php';

$request = Request::fromGlobals();

try {
    $response = match (true) {
        $request->getMethod() !== 'GET' => Response::html(
            '<h1>405 Method Not Allowed</h1>',
            405
        ),

        $request->getPath() === '/' => Response::html(
            renderHomePage()
        ),

        $request->getPath() === '/health' => Response::json([
            'status' => 'ok',
            'php' => PHP_VERSION,
            'time' => (new DateTimeImmutable())->format(
                DateTimeInterface::ATOM
            ),
        ]),

        $request->getPath() === '/about' => Response::html(
            renderAboutPage()
        ),

        $request->getPath() === '/quote' => (
            new QuoteController(
                new QuoteCalculator()
            )
        )->calculate($request),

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
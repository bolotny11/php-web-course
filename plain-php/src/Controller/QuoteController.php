<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Request;
use App\Http\Response;
use App\Service\QuoteCalculator;
use InvalidArgumentException;

final class QuoteController
{
    public function __construct(
        private readonly QuoteCalculator $calculator
    ) {
    }

    public function calculate(Request $request): Response
    {
        try {
            $quantity = $this->getIntegerParameter(
                $request,
                'qty'
            );

            $price = $this->getIntegerParameter(
                $request,
                'price'
            );

            $discount = $this->getIntegerParameter(
                $request,
                'discount'
            );

            $quote = $this->calculator->calculate(
                quantity: $quantity,
                priceKopecks: $price,
                discountPercent: $discount
            );

            return Response::html(
                $this->renderQuote($quote)
            );
        } catch (InvalidArgumentException $exception) {
            return Response::html(
                $this->renderError($exception->getMessage()),
                400
            );
        }
    }

    private function getIntegerParameter(
        Request $request,
        string $name
    ): int {
        $value = $request->getQueryParam($name);

        if ($value === null || $value === '') {
            throw new InvalidArgumentException(
                "Parameter '{$name}' is required."
            );
        }

        if (
            !is_string($value)
            && !is_int($value)
        ) {
            throw new InvalidArgumentException(
                "Parameter '{$name}' must be an integer."
            );
        }

        if (
            filter_var(
                $value,
                FILTER_VALIDATE_INT
            ) === false
        ) {
            throw new InvalidArgumentException(
                "Parameter '{$name}' must be an integer."
            );
        }

        return (int) $value;
    }

    private function renderQuote(
        \App\Domain\Quote $quote
    ): string {
        $quantity = htmlspecialchars(
            (string) $quote->getQuantity(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $price = htmlspecialchars(
            $quote->getPrice()->format(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $discount = htmlspecialchars(
            (string) $quote->getDiscountPercent(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $subtotal = htmlspecialchars(
            $quote->getSubtotal()->format(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $discountAmount = htmlspecialchars(
            $quote->getDiscountAmount()->format(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $total = htmlspecialchars(
            $quote->getTotal()->format(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        return <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Quote</title>
</head>
<body>
    <h1>Расчёт стоимости</h1>

    <p>Количество: {$quantity}</p>
    <p>Цена: {$price}</p>
    <p>Скидка: {$discount}%</p>

    <hr>

    <p>Сумма без скидки: {$subtotal}</p>
    <p>Размер скидки: {$discountAmount}</p>
    <h2>Итого: {$total}</h2>
</body>
</html>
HTML;
    }

    private function renderError(string $message): string
    {
        $escapedMessage = htmlspecialchars(
            $message,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        return <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ошибка</title>
</head>
<body>
    <h1>Ошибка запроса</h1>
    <p>{$escapedMessage}</p>
</body>
</html>
HTML;
    }
}
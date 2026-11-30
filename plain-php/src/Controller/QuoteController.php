<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\Quote;
use App\Http\Request;
use App\Http\Response;
use App\Service\QuoteCalculator;
use InvalidArgumentException;

final class QuoteController
{
    private const FIELDS = ['qty', 'price', 'discount'];

    private const DEFAULTS = [
        'qty' => '10',
        'price' => '1250',
        'discount' => '7',
    ];

    public function __construct(
        private readonly QuoteCalculator $calculator
    ) {
    }

    public function calculate(Request $request): Response
    {
        if ($this->hasNoParameters($request)) {
            return Response::html(
                $this->renderPage(self::DEFAULTS, '')
            );
        }

        $values = $this->collectValues($request);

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
                $this->renderPage($values, $this->renderQuote($quote))
            );
        } catch (InvalidArgumentException $exception) {
            return Response::html(
                $this->renderPage(
                    $values,
                    $this->renderError($exception->getMessage())
                ),
                400
            );
        }
    }

    private function hasNoParameters(Request $request): bool
    {
        foreach (self::FIELDS as $name) {
            if ($request->getQueryParam($name) !== null) {
                return false;
            }
        }

        return true;
    }

    /**
     * Значения для повторного показа в полях формы (только строки).
     *
     * @return array<string, string>
     */
    private function collectValues(Request $request): array
    {
        $values = [];

        foreach (self::FIELDS as $name) {
            $value = $request->getQueryParam($name);
            $values[$name] = is_string($value) ? $value : '';
        }

        return $values;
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

    private function escape(string $value): string
    {
        return htmlspecialchars(
            $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    /**
     * @param array<string, string> $values
     */
    private function renderPage(array $values, string $content): string
    {
        $qty = $this->escape($values['qty']);
        $price = $this->escape($values['price']);
        $discount = $this->escape($values['discount']);

        return <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Расчёт стоимости</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <p><strong>BizFlow</strong></p>

            <nav aria-label="Основная навигация">
                <ul class="menu">
                    <li><a href="/">Главная</a></li>
                    <li><a href="/quote">Расчёт стоимости</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <h1>Расчёт стоимости заказа</h1>

            <p>
                Введите количество, цену за единицу и скидку.
                Цена передаётся в копейках.
            </p>

            <form
                id="quote-form"
                class="form-grid"
                action="/quote"
                method="get"
            >
                <div class="field">
                    <label for="qty">Количество</label>
                    <input
                        id="qty"
                        name="qty"
                        type="number"
                        min="1"
                        step="1"
                        value="{$qty}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="price">Цена за единицу, коп.</label>
                    <input
                        id="price"
                        name="price"
                        type="number"
                        min="1"
                        step="1"
                        value="{$price}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="discount">Скидка, %</label>
                    <input
                        id="discount"
                        name="discount"
                        type="number"
                        min="0"
                        max="50"
                        step="1"
                        value="{$discount}"
                        required
                    >
                </div>

                <div class="actions">
                    <button type="submit">Рассчитать</button>
                </div>
            </form>
        </section>

        {$content}
    </main>

    <footer class="container">
        <p>Учебный проект BizFlow</p>
    </footer>
</body>
</html>
HTML;
    }

    private function renderQuote(Quote $quote): string
    {
        $quantity = $this->escape((string) $quote->getQuantity());
        $price = $this->escape($quote->getPrice()->format());
        $discount = $this->escape((string) $quote->getDiscountPercent());
        $subtotal = $this->escape($quote->getSubtotal()->format());
        $discountAmount = $this->escape($quote->getDiscountAmount()->format());
        $total = $this->escape($quote->getTotal()->format());

        return <<<HTML
<section class="card">
    <h2>Результат</h2>

    <p>Количество: {$quantity}</p>
    <p>Цена: {$price}</p>
    <p>Скидка: {$discount}%</p>

    <hr>

    <p>Сумма без скидки: {$subtotal}</p>
    <p>Размер скидки: {$discountAmount}</p>
    <h3>Итого: {$total}</h3>
</section>
HTML;
    }

    private function renderError(string $message): string
    {
        $escapedMessage = $this->escape($message);

        return <<<HTML
<section class="card">
    <h2>Ошибка запроса</h2>
    <p class="message message--error" role="alert">{$escapedMessage}</p>
</section>
HTML;
    }
}

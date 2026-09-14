<?php

declare(strict_types=1);

namespace Tests;

use App\Service\QuoteCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class QuoteCalculatorTest extends TestCase
{
    private QuoteCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new QuoteCalculator();
    }

    public function testCalculatesQuoteCorrectly(): void
    {
        $quote = $this->calculator->calculate(
            quantity: 10,
            priceKopecks: 1250,
            discountPercent: 7
        );

        self::assertSame(
            12500,
            $quote->getSubtotal()->getKopecks()
        );

        self::assertSame(
            875,
            $quote->getDiscountAmount()->getKopecks()
        );

        self::assertSame(
            11625,
            $quote->getTotal()->getKopecks()
        );
    }

    public function testWorksWithZeroDiscount(): void
    {
        $quote = $this->calculator->calculate(
            quantity: 10,
            priceKopecks: 1250,
            discountPercent: 0
        );

        self::assertSame(
            12500,
            $quote->getTotal()->getKopecks()
        );
    }

    public function testWorksWithMaximumDiscount(): void
    {
        $quote = $this->calculator->calculate(
            quantity: 10,
            priceKopecks: 1250,
            discountPercent: 50
        );

        self::assertSame(
            6250,
            $quote->getTotal()->getKopecks()
        );
    }

    public function testRejectsZeroQuantity(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->calculate(
            quantity: 0,
            priceKopecks: 1250,
            discountPercent: 7
        );
    }

    public function testRejectsNegativePrice(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->calculate(
            quantity: 10,
            priceKopecks: -100,
            discountPercent: 7
        );
    }

    public function testRejectsDiscountGreaterThanFiftyPercent(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->calculate(
            quantity: 10,
            priceKopecks: 1250,
            discountPercent: 51
        );
    }

    public function testRoundsDiscountToNearestKopeck(): void
    {
        $quote = $this->calculator->calculate(
            quantity: 1,
            priceKopecks: 101,
            discountPercent: 50
        );

        self::assertSame(
            51,
            $quote->getDiscountAmount()->getKopecks()
        );

        self::assertSame(
            50,
            $quote->getTotal()->getKopecks()
        );
    }
}
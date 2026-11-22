<?php

declare(strict_types=1);

namespace App\Domain;

enum OrderStatus: string
{
    case Accepted = 'accepted';
    case InProduction = 'in_production';
    case QualityCheck = 'quality_check';
    case Ready = 'ready';
    case Shipped = 'shipped';

    public function label(): string
    {
        return match ($this) {
            self::Accepted => 'Принят',
            self::InProduction => 'В производстве',
            self::QualityCheck => 'Контроль качества',
            self::Ready => 'Готов к отправке',
            self::Shipped => 'Отправлен клиенту',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::cases()
        );
    }
}

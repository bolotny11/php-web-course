<?php

declare(strict_types=1);

namespace App\Service;

final class ProductService
{
    /**
     * @return list<array{id: int, title: string, description: string, price_cents: int, lead_days: int}>
     */
    public function findAll(): array
    {
        return [
            ['id' => 1, 'title' => 'Худи оверсайз', 'description' => 'Плотный футер, вышивка на груди, посадка по меркам.', 'price_cents' => 450000, 'lead_days' => 14],
            ['id' => 2, 'title' => 'Футболка с принтом', 'description' => 'Хлопок 180 г/м², печать по эскизу клиента.', 'price_cents' => 160000, 'lead_days' => 7],
            ['id' => 3, 'title' => 'Свитшот для команды', 'description' => 'Партия от 10 штук, логотип на груди или спине.', 'price_cents' => 290000, 'lead_days' => 21],
            ['id' => 4, 'title' => 'Комплект рабочей одежды', 'description' => 'Куртка и брюки с логотипом компании.', 'price_cents' => 620000, 'lead_days' => 30],
            ['id' => 5, 'title' => 'Платье по меркам', 'description' => 'Индивидуальная выкройка, две примерки.', 'price_cents' => 1250000, 'lead_days' => 25],
            ['id' => 6, 'title' => 'Брюки карго', 'description' => 'Плотный хлопок, усиленные швы, накладные карманы.', 'price_cents' => 540000, 'lead_days' => 14],
            ['id' => 7, 'title' => 'Джинсовая куртка', 'description' => 'Выбор вышивки и фурнитуры, ручная отделка.', 'price_cents' => 980000, 'lead_days' => 20],
            ['id' => 8, 'title' => 'Шоппер с логотипом', 'description' => 'Плотная ткань, печать в один цвет, от 20 штук.', 'price_cents' => 45000, 'lead_days' => 10],
        ];
    }
}

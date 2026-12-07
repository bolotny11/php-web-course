<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Repository\OrderRepositoryInterface;
use App\Repository\RepositoryException;

final class OrderController
{
    public function __construct(private readonly OrderRepositoryInterface $orders)
    {
    }

    public function store(array $input): Response
    {
        $customerId = (int) ($input['customer_id'] ?? 0);
        $items = is_array($input['items'] ?? null) ? $input['items'] : [];

        if ($customerId <= 0 || $items === []) {
            return Response::json(['error' => 'Укажите customer_id и хотя бы одну позицию заказа'], 400);
        }

        $normalizedItems = [];

        foreach ($items as $item) {
            $title = trim((string) ($item['title'] ?? ''));
            $quantity = (int) ($item['quantity'] ?? 0);
            $priceCents = (int) ($item['price_cents'] ?? 0);

            if ($title === '' || $quantity <= 0 || $priceCents <= 0) {
                return Response::json(
                    ['error' => 'Каждая позиция должна содержать title, quantity > 0 и price_cents > 0'],
                    400
                );
            }

            $normalizedItems[] = ['title' => $title, 'quantity' => $quantity, 'price_cents' => $priceCents];
        }

        try {
            $order = $this->orders->createWithItems($customerId, $normalizedItems);
        } catch (RepositoryException) {
            return Response::json(['error' => 'Не удалось создать заказ, изменения отменены.'], 500);
        }

        return Response::json($order->toArray(), 201);
    }
}

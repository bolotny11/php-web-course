<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\OrderStatus;
use App\Http\ApiResponse;
use App\Service\OrderService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class OrderController
{
    public function __construct(private readonly OrderService $orders)
    {
    }

    #[Route('/orders', name: 'order_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $status = null;

        if ($request->query->has('status')) {
            $status = OrderStatus::tryFrom((string) $request->query->get('status'));

            if ($status === null) {
                return ApiResponse::json([
                    'error' => 'Неизвестный статус заказа',
                    'allowed' => OrderStatus::values(),
                ], 400);
            }
        }

        $items = $this->orders->findAll($status);

        return ApiResponse::json(['total' => count($items), 'items' => $items]);
    }

    #[Route(
        '/orders/{id}',
        name: 'order_show',
        requirements: ['id' => '[1-9]\d{0,8}'],
        methods: ['GET']
    )]
    public function show(int $id): JsonResponse
    {
        $order = $this->orders->find($id);

        if ($order === null) {
            return ApiResponse::json(['error' => 'Заказ не найден'], 404);
        }

        return ApiResponse::json($order);
    }
}

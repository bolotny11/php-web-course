<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\OrderStatus;
use App\Http\ApiResponse;
use App\Service\CustomerService;
use App\Service\OrderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrderController extends AbstractController
{
    public function __construct(
        private readonly OrderService $orders,
        private readonly CustomerService $customers,
    ) {
    }

    #[Route('/orders', name: 'order_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $raw = (string) $request->query->get('status', '');
        $status = null;
        $error = null;
        $httpStatus = Response::HTTP_OK;

        if ($raw !== '') {
            $status = OrderStatus::tryFrom($raw);

            if ($status === null) {
                $error = 'Неизвестный этап заказа. Выберите этап из списка.';
                $httpStatus = Response::HTTP_BAD_REQUEST;
            }
        }

        return $this->render('order/index.html.twig', [
            'orders' => $error === null ? $this->orders->findAll($status) : [],
            'customers' => $this->customers->namesById(),
            'statuses' => OrderStatus::cases(),
            'current' => $status?->value ?? '',
            'error' => $error,
        ], new Response(status: $httpStatus));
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

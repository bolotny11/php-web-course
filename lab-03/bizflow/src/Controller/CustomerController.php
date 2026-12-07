<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\ApiResponse;
use App\Service\CustomerService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class CustomerController
{
    public function __construct(private readonly CustomerService $customers)
    {
    }

    #[Route('/customers', name: 'customer_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $items = $this->customers->findAll();

        return ApiResponse::json(['total' => count($items), 'items' => $items]);
    }

    #[Route(
        '/customers/{id}',
        name: 'customer_show',
        requirements: ['id' => '[1-9]\d{0,8}'],
        methods: ['GET']
    )]
    public function show(int $id): JsonResponse
    {
        $customer = $this->customers->find($id);

        if ($customer === null) {
            return ApiResponse::json(['error' => 'Клиент не найден'], 404);
        }

        return ApiResponse::json($customer);
    }
}

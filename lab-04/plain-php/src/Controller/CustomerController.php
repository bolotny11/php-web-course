<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Repository\CustomerRepositoryInterface;
use App\Repository\RepositoryException;

final class CustomerController
{
    public function __construct(private readonly CustomerRepositoryInterface $customers)
    {
    }

    public function index(): Response
    {
        return Response::json(array_map(
            static fn ($customer) => $customer->toArray(),
            $this->customers->findAll(),
        ));
    }

    public function show(int $id): Response
    {
        $customer = $this->customers->find($id);

        if ($customer === null) {
            return Response::json(['error' => 'Клиент не найден'], 404);
        }

        return Response::json($customer->toArray());
    }

    public function store(array $input): Response
    {
        $name = trim((string) ($input['name'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));

        if ($name === '' || $email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return Response::json(['error' => 'Укажите корректные имя и email'], 400);
        }

        try {
            $customer = $this->customers->create($name, $email);
        } catch (RepositoryException) {
            return Response::json(['error' => 'Не удалось создать клиента. Возможно, email уже используется.'], 409);
        }

        return Response::json($customer->toArray(), 201);
    }
}

<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\CustomerData;
use App\Form\CustomerType;
use App\Service\CustomerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CustomerController extends AbstractController
{
    private const SEARCH_MAX_LENGTH = 100;

    public function __construct(private readonly CustomerService $customers)
    {
    }

    #[Route('/customers', name: 'customer_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $search = mb_substr(trim((string) $request->query->get('search', '')), 0, self::SEARCH_MAX_LENGTH);
        $sort = (string) $request->query->get('sort', '');
        $error = null;
        $status = Response::HTTP_OK;

        if ($sort !== '' && !in_array($sort, CustomerService::SORTABLE_FIELDS, true)) {
            $error = 'Сортировка по этому полю недоступна. Выберите имя или email.';
            $status = Response::HTTP_BAD_REQUEST;
            $sort = '';
        }

        return $this->render('customer/index.html.twig', [
            'customers' => $error === null ? $this->customers->search($search, $sort) : [],
            'search' => $search,
            'sort' => $sort,
            'error' => $error,
        ], new Response(status: $status));
    }

    #[Route('/customers/new', name: 'customer_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $data = new CustomerData();
        $form = $this->createForm(CustomerType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $customer = $this->customers->create($data);
            $this->addFlash('success', sprintf('Клиент «%s» добавлен.', $customer['name']));

            return $this->redirectToRoute('customer_show', ['id' => $customer['id']]);
        }

        return $this->render('customer/new.html.twig', [
            'form' => $form,
            'comment_max' => CustomerData::COMMENT_MAX_LENGTH,
        ]);
    }

    #[Route(
        '/customers/{id}',
        name: 'customer_show',
        requirements: ['id' => '[1-9]\d{0,8}'],
        methods: ['GET']
    )]
    public function show(int $id): Response
    {
        $customer = $this->customers->find($id);

        if ($customer === null) {
            throw $this->createNotFoundException('Клиент не найден');
        }

        return $this->render('customer/show.html.twig', ['customer' => $customer]);
    }

    #[Route(
        '/customers/{id}/edit',
        name: 'customer_edit',
        requirements: ['id' => '[1-9]\d{0,8}'],
        methods: ['GET', 'POST']
    )]
    public function edit(int $id, Request $request): Response
    {
        $customer = $this->customers->find($id);

        if ($customer === null) {
            throw $this->createNotFoundException('Клиент не найден');
        }

        $data = CustomerData::fromArray($customer);
        $form = $this->createForm(CustomerType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->customers->update($id, $data);
            $this->addFlash('success', sprintf('Данные клиента «%s» обновлены.', $data->name));

            return $this->redirectToRoute('customer_show', ['id' => $id]);
        }

        return $this->render('customer/edit.html.twig', [
            'customer' => $customer,
            'form' => $form,
            'comment_max' => CustomerData::COMMENT_MAX_LENGTH,
        ]);
    }
}

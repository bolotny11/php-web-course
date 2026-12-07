<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\ApiResponse;
use App\Service\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    public function __construct(private readonly DashboardService $dashboard)
    {
    }

    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('page.html.twig', [
            'title' => 'Главная',
            'heading' => 'Нить: заказы и производство',
            'paragraphs' => [
                'Система управления заказами и производством бренда кастомной одежды «Нить».',
                'Здесь будет личный кабинет клиента: заказы, этапы пошива и история изменений.',
            ],
            'links' => [
                ['href' => $this->generateUrl('dashboard'), 'label' => 'Сводка (dashboard)'],
                ['href' => $this->generateUrl('customer_list'), 'label' => 'Клиенты'],
                ['href' => $this->generateUrl('order_list'), 'label' => 'Заказы'],
                ['href' => $this->generateUrl('about'), 'label' => 'О бренде'],
                ['href' => $this->generateUrl('contacts'), 'label' => 'Контакты'],
                ['href' => $this->generateUrl('health'), 'label' => 'Health check'],
                ['href' => $this->generateUrl('request_info'), 'label' => 'Информация о запросе'],
            ],
        ]);
    }

    #[Route('/dashboard', name: 'dashboard', methods: ['GET'])]
    public function dashboard(): JsonResponse
    {
        return ApiResponse::json($this->dashboard->summary());
    }

    // Маршрут /about описан в config/routes.yaml
    public function about(): Response
    {
        return $this->render('page.html.twig', [
            'title' => 'О бренде',
            'heading' => 'О бренде «Нить»',
            'paragraphs' => [
                'Нить шьёт одежду на заказ: от единичных вещей по меркам до партий с логотипом для команд.',
                'Каждый заказ проходит этапы: принят, в производстве, контроль качества, готов, отправлен.',
            ],
        ]);
    }

    // Маршрут /contacts описан в config/routes/contacts.php
    public function contacts(): Response
    {
        return $this->render('page.html.twig', [
            'title' => 'Контакты',
            'heading' => 'Контакты',
            'paragraphs' => [
                'Это учебный проект, контакты условные: hello@example.com.',
            ],
        ]);
    }
}

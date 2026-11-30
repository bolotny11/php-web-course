<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\OrderStatus;
use App\Service\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
        return $this->render('home/index.html.twig', [
            'stages' => OrderStatus::cases(),
        ]);
    }

    #[Route('/dashboard', name: 'dashboard', methods: ['GET'])]
    public function dashboard(): Response
    {
        return $this->render('dashboard/index.html.twig', [
            'summary' => $this->dashboard->summary(),
        ]);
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

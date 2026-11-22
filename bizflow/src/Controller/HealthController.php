<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Attribute\Route;

final class HealthController
{
    #[Route('/health', name: 'health', methods: ['GET'])]
    public function health(): JsonResponse
    {
        return ApiResponse::json([
            'status' => 'ok',
            'app' => 'Нить',
            'php' => PHP_VERSION,
            'symfony' => Kernel::VERSION,
            'time' => (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM),
        ]);
    }

    #[Route('/request-info', name: 'request_info', methods: ['GET'])]
    public function requestInfo(Request $request): JsonResponse
    {
        $query = $request->query->all();

        return ApiResponse::json([
            'method' => $request->getMethod(),
            'path' => $request->getPathInfo(),
            // пустой массив в JSON стал бы [], а по заданию нужен объект {}
            'query' => $query === [] ? new \stdClass() : $query,
            'userAgent' => $request->headers->get('User-Agent'),
        ]);
    }
}

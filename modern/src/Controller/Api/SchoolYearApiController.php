<?php

namespace App\Controller\Api;

use App\Service\SchoolYearService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class SchoolYearApiController extends AbstractController
{
    public function __construct(private readonly SchoolYearService $years)
    {
    }

    #[Route('/school-years', name: 'api_school_years_list', methods: ['GET'])]
    public function list(): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        return $this->json(['data' => $this->years->summaries()]);
    }

    #[Route('/school-years/{id}', name: 'api_school_years_show', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $year = $this->years->find($id);
        if (null === $year) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe el año lectivo solicitado.');
        }

        return $this->json($this->years->detail($year));
    }

    private function unauthorized(): JsonResponse
    {
        return $this->error(Response::HTTP_UNAUTHORIZED, 'Se requiere una sesión autenticada.');
    }

    private function error(int $status, string $message): JsonResponse
    {
        return new JsonResponse(
            ['error' => ['code' => $status, 'message' => $message]],
            $status,
        );
    }
}

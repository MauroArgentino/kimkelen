<?php

namespace App\Controller\Api;

use App\Service\CareerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class CareerApiController extends AbstractController
{
    public function __construct(private readonly CareerService $careers)
    {
    }

    #[Route('/careers', name: 'api_careers_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $query = trim((string) $request->query->get('query', ''));

        return $this->json(['data' => $this->careers->summaries($query)]);
    }

    #[Route('/careers/{id}', name: 'api_careers_show', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $career = $this->careers->find($id);
        if (null === $career) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe el plan de estudios solicitado.');
        }

        return $this->json($this->careers->detail($career));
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

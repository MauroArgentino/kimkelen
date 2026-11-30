<?php

namespace App\Controller\Api;

use App\Service\ClassroomService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class ClassroomApiController extends AbstractController
{
    public function __construct(private readonly ClassroomService $classrooms)
    {
    }

    #[Route('/classrooms', name: 'api_classrooms_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $query = trim((string) $request->query->get('query', ''));

        return $this->json(['data' => $this->classrooms->summaries($query)]);
    }

    #[Route('/classrooms/{id}', name: 'api_classrooms_show', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $classroom = $this->classrooms->find($id);
        if (null === $classroom) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe el aula solicitada.');
        }

        return $this->json($this->classrooms->detail($classroom));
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

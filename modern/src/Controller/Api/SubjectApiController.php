<?php

namespace App\Controller\Api;

use App\Service\SubjectService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class SubjectApiController extends AbstractController
{
    public function __construct(private readonly SubjectService $subjects)
    {
    }

    #[Route('/subjects', name: 'api_subjects_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $query = trim((string) $request->query->get('query', ''));

        return $this->json(['data' => $this->subjects->summaries($query)]);
    }

    #[Route('/subjects/{id}', name: 'api_subjects_show', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $subject = $this->subjects->find($id);
        if (null === $subject) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe la materia solicitada.');
        }

        return $this->json($this->subjects->detail($subject));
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

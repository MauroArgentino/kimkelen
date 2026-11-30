<?php

namespace App\Controller\Api;

use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class UserApiController extends AbstractController
{
    public function __construct(private readonly UserService $users)
    {
    }

    #[Route('/users', name: 'api_users_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->error(Response::HTTP_FORBIDDEN, 'Se requiere el rol de administrador.');
        }

        $query = trim((string) $request->query->get('query', ''));

        return $this->json(['data' => $this->users->summaries($query)]);
    }

    #[Route('/users/{id}', name: 'api_users_show', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->error(Response::HTTP_FORBIDDEN, 'Se requiere el rol de administrador.');
        }

        $user = $this->users->find($id);
        if (null === $user) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe el usuario solicitado.');
        }

        return $this->json($this->users->detail($user));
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

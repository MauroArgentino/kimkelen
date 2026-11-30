<?php

namespace App\Controller;

use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    public function __construct(private readonly UserService $users)
    {
    }

    #[Route('/users', name: 'user_index')]
    public function index(Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $query = trim((string) $request->query->get('query', ''));

        return $this->render('user/index.html.twig', [
            'users' => $this->users->summaries($query),
            'query' => $query,
        ]);
    }

    #[Route('/users/{id}', name: 'user_show', requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $user = $this->users->find($id);
        if (null === $user) {
            throw $this->createNotFoundException('No existe el usuario solicitado.');
        }

        return $this->render('user/show.html.twig', [
            'user' => $this->users->detail($user),
        ]);
    }
}

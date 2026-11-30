<?php

namespace App\Controller;

use App\Service\ClassroomService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ClassroomController extends AbstractController
{
    public function __construct(private readonly ClassroomService $classrooms)
    {
    }

    #[Route('/classrooms', name: 'classroom_index')]
    public function index(Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $query = trim((string) $request->query->get('query', ''));

        return $this->render('classroom/index.html.twig', [
            'classrooms' => $this->classrooms->summaries($query),
            'query' => $query,
        ]);
    }

    #[Route('/classrooms/{id}', name: 'classroom_show', requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $classroom = $this->classrooms->find($id);
        if (null === $classroom) {
            throw $this->createNotFoundException('No existe el aula solicitada.');
        }

        return $this->render('classroom/show.html.twig', [
            'classroom' => $this->classrooms->detail($classroom),
        ]);
    }
}

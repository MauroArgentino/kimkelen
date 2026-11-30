<?php

namespace App\Controller;

use App\Service\SubjectService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SubjectController extends AbstractController
{
    public function __construct(private readonly SubjectService $subjects)
    {
    }

    #[Route('/subjects', name: 'subject_index')]
    public function index(Request $request): Response
    {
        $query = trim((string) $request->query->get('query', ''));

        return $this->render('subject/index.html.twig', [
            'subjects' => $this->subjects->summaries($query),
            'query' => $query,
        ]);
    }

    #[Route('/subjects/{id}', name: 'subject_show', requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        $subject = $this->subjects->find($id);
        if (null === $subject) {
            throw $this->createNotFoundException('No existe la materia solicitada.');
        }

        return $this->render('subject/show.html.twig', [
            'subject' => $this->subjects->detail($subject),
        ]);
    }
}

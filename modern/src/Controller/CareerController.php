<?php

namespace App\Controller;

use App\Service\CareerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CareerController extends AbstractController
{
    public function __construct(private readonly CareerService $careers)
    {
    }

    #[Route('/careers', name: 'career_index')]
    public function index(Request $request): Response
    {
        $query = trim((string) $request->query->get('query', ''));

        return $this->render('career/index.html.twig', [
            'careers' => $this->careers->summaries($query),
            'query' => $query,
        ]);
    }

    #[Route('/careers/{id}', name: 'career_show', requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        $career = $this->careers->find($id);
        if (null === $career) {
            throw $this->createNotFoundException('No existe el plan de estudios solicitado.');
        }

        return $this->render('career/show.html.twig', [
            'career' => $this->careers->detail($career),
        ]);
    }
}

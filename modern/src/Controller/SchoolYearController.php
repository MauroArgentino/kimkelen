<?php

namespace App\Controller;

use App\Service\SchoolYearService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SchoolYearController extends AbstractController
{
    public function __construct(private readonly SchoolYearService $years)
    {
    }

    #[Route('/school-years', name: 'school_year_index')]
    public function index(): Response
    {
        return $this->render('school_year/index.html.twig', [
            'years' => $this->years->summaries(),
        ]);
    }

    #[Route('/school-years/{id}', name: 'school_year_show', requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        $year = $this->years->find($id);
        if (null === $year) {
            throw $this->createNotFoundException('No existe el año lectivo solicitado.');
        }

        return $this->render('school_year/show.html.twig', [
            'year' => $this->years->detail($year),
        ]);
    }
}

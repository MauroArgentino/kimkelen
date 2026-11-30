<?php

namespace App\Controller;

use App\Analytics\AnalyticService;
use App\Entity\CareerStudent;
use App\Entity\Student;
use App\Flavor\FlavorRegistry;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AnalyticController extends AbstractController
{
    public function __construct(
        private readonly AnalyticService $analytics,
        private readonly FlavorRegistry $flavors,
        private readonly EntityManagerInterface $em,
    ) {
    }

    #[Route('/student/{id}/analytical', name: 'student_analytical', requirements: ['id' => '\\d+'])]
    public function analytical(int $id): Response
    {
        $student = $this->em->find(Student::class, $id);
        if (null === $student) {
            throw $this->createNotFoundException('No existe el estudiante solicitado.');
        }

        $careerStudent = $this->em->getRepository(CareerStudent::class)->findOneBy(['student' => $student]);
        if (null === $careerStudent) {
            throw $this->createNotFoundException('El estudiante no tiene una carrera asociada.');
        }

        return $this->render('analytic/analytical.html.twig', [
            'student' => $student,
            'career_student' => $careerStudent,
            'result' => $this->analytics->resultFor($student),
            'flavor' => $this->flavors->current(),
            'flavor_name' => $this->flavors->currentName(),
        ]);
    }
}

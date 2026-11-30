<?php

namespace App\Controller\Api;

use App\Analytics\AnalyticService;
use App\Api\Dto\AnalyticalResponse;
use App\Api\StudentApiService;
use App\Entity\Student;
use App\Flavor\FlavorRegistry;
use App\Service\StudentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

#[Route('/api')]
final class StudentApiController extends AbstractController
{
    public function __construct(
        private readonly StudentApiService $api,
        private readonly StudentService $students,
        private readonly AnalyticService $analytics,
        private readonly FlavorRegistry $flavors,
        private readonly EntityManagerInterface $em,
    ) {
    }

    #[Route('/students', name: 'api_students_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $page = (int) $request->query->get('page', 1);
        $limit = (int) $request->query->get('limit', 20);
        $query = trim((string) $request->query->get('query', ''));

        return $this->json($this->api->search($query, $page, $limit));
    }

    #[Route('/students/{id}', name: 'api_students_show', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $student = $this->em->find(Student::class, $id);
        if (null === $student) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe el estudiante solicitado.');
        }

        return $this->json($this->api->detail($student));
    }

    #[Route('/students/{id}/history', name: 'api_students_history', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function history(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $student = $this->em->find(Student::class, $id);
        if (null === $student) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe el estudiante solicitado.');
        }

        return $this->json($this->api->history($student));
    }

    #[Route('/students/{id}/analytical', name: 'api_students_analytical', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function analytical(int $id): Response
    {
        if (null === $this->getUser()) {
            return $this->unauthorized();
        }

        $student = $this->em->find(Student::class, $id);
        if (null === $student) {
            return $this->error(Response::HTTP_NOT_FOUND, 'No existe el estudiante solicitado.');
        }

        $careers = $this->students->careerStudents($student);
        $career = $careers[0] ?? null;

        return $this->json(new AnalyticalResponse(
            $student->getId(),
            $this->flavors->currentName(),
            $student->getGlobalFileNumber(),
            $career?->getCareer()?->getCareerName(),
            $this->analytics->resultFor($student),
        ), Response::HTTP_OK, [], [
            // Los DTO del analítico tienen isEmpty()/isComplete(): no son parte del contrato JSON.
            AbstractNormalizer::IGNORED_ATTRIBUTES => ['empty', 'complete'],
        ]);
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

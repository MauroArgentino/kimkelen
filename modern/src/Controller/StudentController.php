<?php

namespace App\Controller;

use App\Entity\Student;
use App\Reference\StudentCareerSchoolYearStatus;
use App\Service\StudentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentController extends AbstractController
{
    public function __construct(
        private readonly StudentService $students,
        private readonly EntityManagerInterface $em,
    ) {
    }

    #[Route('/student', name: 'student_index')]
    public function index(Request $request): Response
    {
        $query = trim((string) $request->query->get('query', ''));
        $students = $this->students->search($query);

        $careers = [];
        foreach ($students as $student) {
            $names = [];
            foreach ($this->students->careerStudents($student) as $careerStudent) {
                $names[] = (string) $careerStudent->getCareer()?->getCareerName();
            }
            $careers[$student->getId()] = implode(', ', array_filter($names));
        }

        return $this->render('student/index.html.twig', [
            'students' => $students,
            'careers' => $careers,
            'query' => $query,
        ]);
    }

    #[Route('/student/{id}', name: 'student_show', requirements: ['id' => '\\d+'])]
    public function show(int $id): Response
    {
        $student = $this->findStudent($id);

        return $this->render('student/show.html.twig', [
            'student' => $student,
            'career_students' => $this->students->careerStudents($student),
            'approved_count' => $this->students->approvedCount($student),
        ]);
    }

    #[Route('/student/{id}/history', name: 'student_history', requirements: ['id' => '\\d+'])]
    public function history(int $id): Response
    {
        $student = $this->findStudent($id);
        $history = $this->students->history($student);

        $approvedByYear = [];
        foreach ($this->students->approvedSubjects($student) as $approved) {
            $year = $approved->getSchoolYear()?->getYear();
            if (null === $year) {
                continue;
            }

            $approvedByYear[$year][] = [
                'name' => $approved->getCareerSubject()?->getSubject()?->getName() ?? '-',
                'year' => $approved->getCareerSubject()?->getYear() ?? '-',
                'mark' => $approved->getMark() ?? '-',
            ];
        }

        return $this->render('student/history.html.twig', [
            'student' => $student,
            'history' => $history,
            'approved_by_year' => $approvedByYear,
            'status_labels' => StudentCareerSchoolYearStatus::options(),
        ]);
    }

    private function findStudent(int $id): Student
    {
        $student = $this->em->find(Student::class, $id);
        if (null === $student) {
            throw $this->createNotFoundException('No existe el estudiante solicitado.');
        }

        return $student;
    }
}

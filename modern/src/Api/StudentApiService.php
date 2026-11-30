<?php

namespace App\Api;

use App\Api\Dto\CareerSummary;
use App\Api\Dto\PaginatedStudents;
use App\Api\Dto\StudentDetail;
use App\Api\Dto\StudentHistoryEntry;
use App\Api\Dto\StudentHistorySubject;
use App\Api\Dto\StudentListItem;
use App\Entity\Student;
use App\Reference\StudentCareerSchoolYearStatus;
use App\Service\StudentService;
use Doctrine\ORM\EntityManagerInterface;

/** Consultas de solo lectura que alimentan la API JSON. */
final class StudentApiService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly StudentService $students,
    ) {
    }

    public function search(string $query, int $page, int $limit): PaginatedStudents
    {
        $page = max(1, $page);
        $limit = min(100, max(1, $limit));

        $repository = $this->em->getRepository(Student::class);
        $qb = $repository->createQueryBuilder('s')
            ->addSelect('p')
            ->join('s.person', 'p')
            ->orderBy('p.lastname', 'ASC')
            ->addOrderBy('p.firstname', 'ASC');

        $countQb = $repository->createQueryBuilder('s')
            ->select('COUNT(s.id)')
            ->join('s.person', 'p');

        if ('' !== $query) {
            $where = 'p.lastname LIKE :q OR p.firstname LIKE :q OR s.globalFileNumber LIKE :q OR p.identificationNumber LIKE :q';
            $qb->andWhere($where)->setParameter('q', '%' . $query . '%');
            $countQb->andWhere($where)->setParameter('q', '%' . $query . '%');
        }

        $total = (int) $countQb->getQuery()->getSingleScalarResult();
        /** @var array<int, Student> $students */
        $students = $qb->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = [];
        foreach ($students as $student) {
            $careers = array_map(
                CareerSummary::fromEntity(...),
                $this->students->careerStudents($student),
            );
            $data[] = StudentListItem::fromEntity($student, $careers);
        }

        return new PaginatedStudents($data, $page, $limit, $total, (int) ceil($total / $limit));
    }

    public function detail(Student $student): StudentDetail
    {
        $careers = array_map(
            CareerSummary::fromEntity(...),
            $this->students->careerStudents($student),
        );

        return StudentDetail::fromEntity($student, $careers, $this->students->approvedCount($student));
    }

    /** @return array<int, StudentHistoryEntry> */
    public function history(Student $student): array
    {
        $subjectsByYear = [];
        foreach ($this->students->approvedSubjects($student) as $approved) {
            $year = $approved->getSchoolYear()?->getYear();
            if (null === $year) {
                continue;
            }

            $subjectsByYear[$year][] = new StudentHistorySubject(
                $approved->getCareerSubject()?->getSubject()?->getName() ?? '-',
                $approved->getCareerSubject()?->getYear() ?? 0,
                $approved->getMark(),
                'Aprobado',
            );
        }

        $entries = [];
        foreach ($this->students->history($student) as $entry) {
            $careerSchoolYear = $entry->getCareerSchoolYear();
            $schoolYear = $careerSchoolYear?->getSchoolYear()?->getYear() ?? 0;
            $status = $entry->getStatus();

            $entries[] = new StudentHistoryEntry(
                $schoolYear,
                $careerSchoolYear?->getCareer()?->getCareerName() ?? '',
                $entry->getYear() ?? 0,
                $status ?? 0,
                StudentCareerSchoolYearStatus::label($status),
                $subjectsByYear[$schoolYear] ?? [],
            );
        }

        return $entries;
    }
}

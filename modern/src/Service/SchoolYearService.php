<?php

namespace App\Service;

use App\Api\Dto\CareerSchoolYearSummary;
use App\Api\Dto\CourseSummary;
use App\Api\Dto\SchoolYearDetail;
use App\Api\Dto\SchoolYearSummary;
use App\Entity\CareerSchoolYear;
use App\Entity\Course;
use App\Entity\SchoolYear;
use App\Entity\SchoolYearStudent;
use Doctrine\ORM\EntityManagerInterface;

final class SchoolYearService
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return array<int, SchoolYearSummary> */
    public function summaries(): array
    {
        $years = $this->em->getRepository(SchoolYear::class)
            ->findBy([], ['year' => 'DESC', 'id' => 'DESC']);

        $careers = $this->careerCounts();
        $courses = $this->courseCounts();
        $students = $this->studentCounts();

        return array_map(
            fn (SchoolYear $year): SchoolYearSummary => $this->summary($year, $careers, $courses, $students),
            $years,
        );
    }

    public function find(int $id): ?SchoolYear
    {
        return $this->em->find(SchoolYear::class, $id);
    }

    public function detail(SchoolYear $year): SchoolYearDetail
    {
        $careers = $this->em->getRepository(CareerSchoolYear::class)
            ->findBy(['schoolYear' => $year], ['id' => 'ASC']);
        $courses = $this->em->getRepository(Course::class)
            ->findBy(['schoolYear' => $year], ['name' => 'ASC']);

        $careersCount = $this->careerCounts();
        $coursesCount = $this->courseCounts();
        $studentsCount = $this->studentCounts();
        $yearId = (int) $year->getId();

        return new SchoolYearDetail(
            $yearId,
            $year->getYear(),
            (bool) $year->getIsActive(),
            (bool) $year->getIsClosed(),
            $careersCount[$yearId] ?? 0,
            $coursesCount[$yearId] ?? 0,
            $studentsCount[$yearId] ?? 0,
            array_map(CareerSchoolYearSummary::fromEntity(...), $careers),
            array_map(CourseSummary::fromEntity(...), $courses),
        );
    }

    /** @param array<int, int> $careers @param array<int, int> $courses @param array<int, int> $students */
    private function summary(SchoolYear $year, array $careers, array $courses, array $students): SchoolYearSummary
    {
        $id = (int) $year->getId();

        return new SchoolYearSummary(
            $id,
            $year->getYear(),
            (bool) $year->getIsActive(),
            (bool) $year->getIsClosed(),
            $careers[$id] ?? 0,
            $courses[$id] ?? 0,
            $students[$id] ?? 0,
        );
    }

    /** @return array<int, int> */
    private function careerCounts(): array
    {
        return $this->countBySchoolYear(CareerSchoolYear::class, 'csy');
    }

    /** @return array<int, int> */
    private function courseCounts(): array
    {
        return $this->countBySchoolYear(Course::class, 'c');
    }

    /** @return array<int, int> */
    private function studentCounts(): array
    {
        return $this->countBySchoolYear(
            SchoolYearStudent::class,
            'sys',
            'sys.isDeleted = false OR sys.isDeleted IS NULL',
        );
    }

    /** @return array<int, int> */
    private function countBySchoolYear(string $entity, string $alias, ?string $where = null): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select(sprintf('IDENTITY(%s.schoolYear) AS yearId', $alias))
            ->addSelect(sprintf('COUNT(%s.id) AS total', $alias))
            ->from($entity, $alias)
            ->groupBy(sprintf('%s.schoolYear', $alias));

        if (null !== $where) {
            $qb->where($where);
        }

        $counts = [];
        foreach ($qb->getQuery()->getArrayResult() as $row) {
            $counts[(int) $row['yearId']] = (int) $row['total'];
        }

        return $counts;
    }
}

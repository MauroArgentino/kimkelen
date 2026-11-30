<?php

namespace App\Service;

use App\Api\Dto\SubjectDetail;
use App\Api\Dto\SubjectPlanUsage;
use App\Api\Dto\SubjectSummary;
use App\Entity\CareerSubject;
use App\Entity\CourseSubject;
use App\Entity\Subject;
use Doctrine\ORM\EntityManagerInterface;

final class SubjectService
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return array<int, SubjectSummary> */
    public function summaries(string $query = ''): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select('s')
            ->from(Subject::class, 's')
            ->orderBy('s.name', 'ASC')
            ->addOrderBy('s.id', 'ASC');

        if ('' !== $query) {
            $qb->andWhere('LOWER(s.name) LIKE :query OR LOWER(s.fantasyName) LIKE :query')
                ->setParameter('query', '%' . mb_strtolower($query) . '%');
        }

        $plans = $this->plansCountBySubject();
        $courses = $this->coursesCountBySubject();

        return array_map(
            static fn (Subject $subject): SubjectSummary => new SubjectSummary(
                (int) $subject->getId(),
                $subject->getName(),
                $subject->getFantasyName(),
                $plans[(int) $subject->getId()] ?? 0,
                $courses[(int) $subject->getId()] ?? 0,
            ),
            $qb->getQuery()->getResult(),
        );
    }

    public function find(int $id): ?Subject
    {
        return $this->em->find(Subject::class, $id);
    }

    public function detail(Subject $subject): SubjectDetail
    {
        $plans = $this->em->createQueryBuilder()
            ->select('c.id AS careerId', 'c.careerName AS careerName', 'c.planName AS planName')
            ->addSelect('cs.year AS year', 'o.name AS orientation')
            ->from(CareerSubject::class, 'cs')
            ->join('cs.career', 'c')
            ->leftJoin('cs.orientation', 'o')
            ->where('cs.subject = :subject')
            ->setParameter('subject', $subject)
            ->orderBy('c.careerName', 'ASC')
            ->addOrderBy('c.planName', 'ASC')
            ->addOrderBy('cs.year', 'ASC')
            ->getQuery()
            ->getArrayResult();

        $usages = array_map(
            static fn (array $row): SubjectPlanUsage => new SubjectPlanUsage(
                (int) $row['careerId'],
                (string) $row['careerName'],
                (string) $row['planName'],
                (int) $row['year'],
                null !== $row['orientation'] ? (string) $row['orientation'] : null,
            ),
            $plans,
        );

        $plansCounts = $this->plansCountBySubject();
        $courseCounts = $this->coursesCountBySubject();
        $subjectId = (int) $subject->getId();

        return new SubjectDetail(
            $subjectId,
            $subject->getName(),
            $subject->getFantasyName(),
            $plansCounts[$subjectId] ?? 0,
            $courseCounts[$subjectId] ?? 0,
            $usages,
        );
    }

    /** @return array<int, int> */
    private function plansCountBySubject(): array
    {
        $rows = $this->em->createQueryBuilder()
            ->select('IDENTITY(cs.subject) AS subjectId')
            ->addSelect('COUNT(cs.id) AS total')
            ->from(CareerSubject::class, 'cs')
            ->groupBy('cs.subject')
            ->getQuery()
            ->getArrayResult();

        return $this->indexCounts($rows, 'subjectId');
    }

    /** @return array<int, int> */
    private function coursesCountBySubject(): array
    {
        $rows = $this->em->createQueryBuilder()
            ->select('IDENTITY(cs.subject) AS subjectId')
            ->addSelect('COUNT(csj.id) AS total')
            ->from(CourseSubject::class, 'csj')
            ->join('csj.careerSubjectSchoolYear', 'csy')
            ->join('csy.careerSubject', 'cs')
            ->groupBy('cs.subject')
            ->getQuery()
            ->getArrayResult();

        return $this->indexCounts($rows, 'subjectId');
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     *
     * @return array<int, int>
     */
    private function indexCounts(array $rows, string $key): array
    {
        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row[$key]] = (int) $row['total'];
        }

        return $counts;
    }
}

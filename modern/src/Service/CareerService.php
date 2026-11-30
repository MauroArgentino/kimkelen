<?php

namespace App\Service;

use App\Api\Dto\CareerDetail;
use App\Api\Dto\CareerPlanSummary;
use App\Api\Dto\CareerSubjectSummary;
use App\Api\Dto\StudyPlanYear;
use App\Entity\Career;
use App\Entity\CareerStudent;
use App\Entity\CareerSubject;
use App\Entity\Correlative;
use Doctrine\ORM\EntityManagerInterface;

final class CareerService
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return array<int, CareerPlanSummary> */
    public function summaries(string $query = ''): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select('c')
            ->from(Career::class, 'c')
            ->orderBy('c.careerName', 'ASC')
            ->addOrderBy('c.planName', 'ASC')
            ->addOrderBy('c.id', 'ASC');

        if ('' !== $query) {
            $qb->andWhere('LOWER(c.careerName) LIKE :query OR LOWER(c.planName) LIKE :query')
                ->setParameter('query', '%' . mb_strtolower($query) . '%');
        }

        $subjects = $this->subjectCounts();
        $students = $this->studentCounts();
        $orientations = $this->orientationsByCareer();

        return array_map(
            static fn (Career $career): CareerPlanSummary => new CareerPlanSummary(
                (int) $career->getId(),
                $career->getCareerName(),
                $career->getPlanName(),
                $career->getQuantityYears(),
                $subjects[(int) $career->getId()] ?? 0,
                $students[(int) $career->getId()] ?? 0,
                $orientations[(int) $career->getId()] ?? [],
            ),
            $qb->getQuery()->getResult(),
        );
    }

    public function find(int $id): ?Career
    {
        return $this->em->find(Career::class, $id);
    }

    public function detail(Career $career): CareerDetail
    {
        $careerId = (int) $career->getId();
        $subjects = $this->em->getRepository(CareerSubject::class)
            ->findBy(['career' => $career], ['year' => 'ASC', 'id' => 'ASC']);

        $correlatives = $this->correlativesByCareerSubject($career);

        $byYear = [];
        $maxYear = (int) $career->getQuantityYears();
        foreach ($subjects as $careerSubject) {
            $byYear[$careerSubject->getYear()][] = CareerSubjectSummary::fromEntity(
                $careerSubject,
                $correlatives[(int) $careerSubject->getId()] ?? [],
            );
            $maxYear = max($maxYear, $careerSubject->getYear());
        }

        $years = [];
        for ($year = 1; $year <= $maxYear; ++$year) {
            $yearSubjects = $byYear[$year] ?? [];
            usort(
                $yearSubjects,
                static fn (CareerSubjectSummary $a, CareerSubjectSummary $b): int => strcasecmp($a->name, $b->name),
            );
            $years[] = new StudyPlanYear($year, $yearSubjects);
        }

        $subjectCounts = $this->subjectCounts();
        $studentCounts = $this->studentCounts();
        $orientations = $this->orientationsByCareer();

        return new CareerDetail(
            $careerId,
            $career->getCareerName(),
            $career->getPlanName(),
            (int) $career->getQuantityYears(),
            $career->getResolutionNumber(),
            $career->getAraucanoCode(),
            $subjectCounts[$careerId] ?? 0,
            $studentCounts[$careerId] ?? 0,
            $orientations[$careerId] ?? [],
            $years,
        );
    }

    /** @return array<int, int> */
    private function subjectCounts(): array
    {
        $rows = $this->em->createQueryBuilder()
            ->select('IDENTITY(cs.career) AS careerId')
            ->addSelect('COUNT(cs.id) AS total')
            ->from(CareerSubject::class, 'cs')
            ->groupBy('cs.career')
            ->getQuery()
            ->getArrayResult();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row['careerId']] = (int) $row['total'];
        }

        return $counts;
    }

    /** @return array<int, int> */
    private function studentCounts(): array
    {
        $rows = $this->em->createQueryBuilder()
            ->select('IDENTITY(cs.career) AS careerId')
            ->addSelect('COUNT(cs.id) AS total')
            ->from(CareerStudent::class, 'cs')
            ->groupBy('cs.career')
            ->getQuery()
            ->getArrayResult();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row['careerId']] = (int) $row['total'];
        }

        return $counts;
    }

    /** @return array<int, array<int, string>> */
    private function orientationsByCareer(): array
    {
        $rows = $this->em->createQueryBuilder()
            ->select('IDENTITY(cs.career) AS careerId')
            ->addSelect('o.name AS orientation')
            ->from(CareerSubject::class, 'cs')
            ->join('cs.orientation', 'o')
            ->where('cs.orientation IS NOT NULL')
            ->groupBy('cs.career')
            ->addGroupBy('o.name')
            ->orderBy('o.name', 'ASC')
            ->getQuery()
            ->getArrayResult();

        $orientations = [];
        foreach ($rows as $row) {
            $orientations[(int) $row['careerId']][] = (string) $row['orientation'];
        }

        return $orientations;
    }

    /** @return array<int, array<int, string>> */
    private function correlativesByCareerSubject(Career $career): array
    {
        $rows = $this->em->createQueryBuilder()
            ->select('IDENTITY(co.careerSubject) AS subjectId')
            ->addSelect('s.name AS name')
            ->from(Correlative::class, 'co')
            ->join('co.careerSubject', 'cs')
            ->join('co.correlativeCareerSubject', 'ccs')
            ->join('ccs.subject', 's')
            ->where('cs.career = :career')
            ->setParameter('career', $career)
            ->orderBy('s.name', 'ASC')
            ->getQuery()
            ->getArrayResult();

        $correlatives = [];
        foreach ($rows as $row) {
            $correlatives[(int) $row['subjectId']][] = (string) $row['name'];
        }

        return $correlatives;
    }
}

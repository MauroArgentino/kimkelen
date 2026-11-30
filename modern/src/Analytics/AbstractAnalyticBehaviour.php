<?php

namespace App\Analytics;

use App\Entity\Student;
use App\Entity\StudentApprovedCareerSubject;

/**
 * Port del patrón `school_behaviour` del legacy:
 * BaseAnalyticalBehaviour -> DefaultAnalyticalBehaviour -> <Flavor>AnalyticalBehaviour.
 *
 * Cada flavor puede extender esta clase y sobreescribir los puntos de extensión
 * (por ejemplo el estado de un año o el promedio final).
 */
abstract class AbstractAnalyticBehaviour
{
    public const YEAR_COMPLETE = 'C';
    public const YEAR_INCOMPLETE = 'I';

    /** @var array<int, list<array{year:int, status:string, sum:float, count:int, subjects:array<int, StudentApprovedCareerSubject>}>> */
    private array $years = [];
    private ?float $totalAverage = null;

    public function __construct(protected readonly Student $student)
    {
    }

    public function process(iterable $approvedSubjects): AnalyticResult
    {
        foreach ($approvedSubjects as $approved) {
            $year = $approved->getSchoolYear()?->getYear();
            if (null === $year) {
                continue;
            }

            $mark = $this->getMark($approved);
            if (null === $mark) {
                continue;
            }

            if (!isset($this->years[$year])) {
                $this->years[$year] = [
                    'year' => $year,
                    'status' => $this->initialYearStatus($year),
                    'sum' => 0.0,
                    'count' => 0,
                    'subjects' => [],
                ];
            }

            $this->years[$year]['subjects'][] = $approved;
            if ($this->isAverageable($approved)) {
                $this->years[$year]['sum'] += $mark;
                ++$this->years[$year]['count'];
            }
        }

        ksort($this->years);

        $resultYears = [];
        $totalSum = 0.0;
        $totalCount = 0;

        foreach ($this->years as $data) {
            $average = $this->calculateYearAverage($data);
            if (null !== $average) {
                $totalSum += $average;
                ++$totalCount;
            }

            $subjects = [];
            foreach ($data['subjects'] as $approved) {
                $subjects[] = new AnalyticSubject(
                    (string) $approved->getCareerSubject()?->getSubject()?->getName(),
                    $this->formatMark($this->getMark($approved)),
                    $this->isApproved($approved),
                    $approved->getUpdatedAt() ? 'Regular' : null,
                    $approved->getUpdatedAt(),
                    $approved->getIsEquivalence() ? 'Establecimiento anterior' : null,
                );
            }

            $resultYears[] = new AnalyticYear(
                $data['year'],
                $data['status'],
                $average,
                $subjects,
            );
        }

        $this->totalAverage = $totalCount > 0 ? $this->calculateTotalAverage($totalSum, $totalCount) : null;

        return new AnalyticResult($resultYears, $this->totalAverage);
    }

    /** Punto de extensión: en el legacy, una materia con nota es "Curso C". */
    protected function initialYearStatus(int $year): string
    {
        return self::YEAR_COMPLETE;
    }

    /** Punto de extensión: equivalencias y no promediables se omiten del promedio. */
    protected function isAverageable(StudentApprovedCareerSubject $approved): bool
    {
        return !$approved->getIsEquivalence() && null !== $this->getMark($approved);
    }

    protected function calculateYearAverage(array $data): ?float
    {
        if (self::YEAR_COMPLETE !== $data['status'] || 0 === $data['count']) {
            return null;
        }

        return round($data['sum'] / $data['count'], 2);
    }

    protected function calculateTotalAverage(float $sum, int $count): float
    {
        return round($sum / $count, 2);
    }

    protected function isApproved(StudentApprovedCareerSubject $approved): bool
    {
        return null !== $approved->getMark();
    }

    private function getMark(StudentApprovedCareerSubject $approved): ?float
    {
        $mark = $approved->getMark();

        return null === $mark ? null : (float) $mark;
    }

    private function formatMark(?float $mark): ?string
    {
        if (null === $mark) {
            return null;
        }

        $formatted = number_format($mark, 2, ',', '.');

        return str_ends_with($formatted, ',00') ? substr($formatted, 0, -3) : $formatted;
    }
}

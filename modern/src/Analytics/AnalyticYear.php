<?php

namespace App\Analytics;

/** Un año del analítico: estado (C/I), promedio y materias. */
final class AnalyticYear
{
    /** @param array<int, AnalyticSubject> $subjects */
    public function __construct(
        public readonly int $year,
        public readonly string $status,
        public readonly ?float $average,
        public readonly array $subjects,
    ) {
    }

    public function isComplete(): bool
    {
        return AbstractAnalyticBehaviour::YEAR_COMPLETE === $this->status;
    }
}

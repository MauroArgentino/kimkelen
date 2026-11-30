<?php

namespace App\Api\Dto;

final class StudyPlanYear
{
    /**
     * @param array<int, CareerSubjectSummary> $subjects
     */
    public function __construct(
        public readonly int $year,
        public readonly array $subjects,
    ) {
    }
}

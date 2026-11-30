<?php

namespace App\Api\Dto;

final class CareerPlanSummary
{
    /**
     * @param array<int, string> $orientations
     */
    public function __construct(
        public readonly int $id,
        public readonly string $careerName,
        public readonly string $planName,
        public readonly int $quantityYears,
        public readonly int $subjectsCount,
        public readonly int $studentsCount,
        public readonly array $orientations,
    ) {
    }
}

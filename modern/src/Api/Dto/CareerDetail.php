<?php

namespace App\Api\Dto;

final class CareerDetail
{
    /**
     * @param array<int, string>    $orientations
     * @param array<int, StudyPlanYear> $years
     */
    public function __construct(
        public readonly int $id,
        public readonly string $careerName,
        public readonly string $planName,
        public readonly int $quantityYears,
        public readonly ?string $resolutionNumber,
        public readonly ?int $araucanoCode,
        public readonly int $subjectsCount,
        public readonly int $studentsCount,
        public readonly array $orientations,
        public readonly array $years,
    ) {
    }
}

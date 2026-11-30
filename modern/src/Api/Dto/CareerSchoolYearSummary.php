<?php

namespace App\Api\Dto;

use App\Entity\CareerSchoolYear;

final class CareerSchoolYearSummary
{
    public function __construct(
        public readonly int $id,
        public readonly int $careerId,
        public readonly string $careerName,
        public readonly string $planName,
        public readonly bool $isProcessed,
    ) {
    }

    public static function fromEntity(CareerSchoolYear $careerSchoolYear): self
    {
        $career = $careerSchoolYear->getCareer();

        return new self(
            (int) $careerSchoolYear->getId(),
            (int) $career?->getId(),
            $career?->getCareerName() ?? '-',
            $career?->getPlanName() ?? '-',
            (bool) $careerSchoolYear->getIsProcessed(),
        );
    }
}

<?php

namespace App\Api\Dto;

use App\Entity\CareerStudent;

final class CareerSummary
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $name,
        public readonly ?int $startYear,
    ) {
    }

    public static function fromEntity(CareerStudent $careerStudent): self
    {
        return new self(
            $careerStudent->getId(),
            $careerStudent->getCareer()?->getCareerName(),
            $careerStudent->getStartYear(),
        );
    }
}

<?php

namespace App\Api\Dto;

use App\Entity\CareerSubject;

final class CareerSubjectSummary
{
    /**
     * @param array<int, string> $correlatives
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $fantasyName,
        public readonly int $year,
        public readonly bool $isOption,
        public readonly ?string $orientation,
        public readonly ?string $subOrientation,
        public readonly bool $hasCorrelativePreviousYear,
        public readonly array $correlatives,
    ) {
    }

    /**
     * @param array<int, string> $correlatives
     */
    public static function fromEntity(CareerSubject $careerSubject, array $correlatives): self
    {
        $subject = $careerSubject->getSubject();

        return new self(
            (int) $careerSubject->getId(),
            $subject?->getName() ?? '-',
            $subject?->getFantasyName() ?? '-',
            $careerSubject->getYear(),
            (bool) $careerSubject->getIsOption(),
            $careerSubject->getOrientation()?->getName(),
            $careerSubject->getSubOrientation()?->getName(),
            (bool) $careerSubject->getHasCorrelativePreviousYear(),
            $correlatives,
        );
    }
}

<?php

namespace App\Api\Dto;

use App\Entity\Course;

final class CourseSummary
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $divisionName,
        public readonly ?int $divisionYear,
        public readonly ?int $quota,
        public readonly bool $isClosed,
    ) {
    }

    public static function fromEntity(Course $course): self
    {
        $division = $course->getDivision();

        return new self(
            (int) $course->getId(),
            $course->getName(),
            $division?->getDivisionTitle()?->getName(),
            $division?->getYear(),
            $course->getQuota(),
            (bool) $course->getIsClosed(),
        );
    }
}

<?php

namespace App\Api\Dto;

use App\Entity\Student;

final class StudentDetail
{
    /** @param array<int, CareerSummary> $careers */
    public function __construct(
        public readonly int $id,
        public readonly string $globalFileNumber,
        public readonly PersonSummary $person,
        public readonly array $careers,
        public readonly int $approvedSubjectsCount,
    ) {
    }

    /** @param array<int, CareerSummary> $careers */
    public static function fromEntity(Student $student, array $careers, int $approvedSubjectsCount): self
    {
        return new self(
            $student->getId(),
            $student->getGlobalFileNumber(),
            $student->getPerson() ? PersonSummary::fromEntity($student->getPerson()) : PersonSummary::empty(),
            $careers,
            $approvedSubjectsCount,
        );
    }
}

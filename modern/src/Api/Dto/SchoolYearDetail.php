<?php

namespace App\Api\Dto;

final class SchoolYearDetail
{
    /**
     * @param array<int, CareerSchoolYearSummary> $careers
     * @param array<int, CourseSummary> $courses
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $year,
        public readonly bool $isActive,
        public readonly bool $isClosed,
        public readonly int $careersCount,
        public readonly int $coursesCount,
        public readonly int $studentsCount,
        public readonly array $careers,
        public readonly array $courses,
    ) {
    }
}

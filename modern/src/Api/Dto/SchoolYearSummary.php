<?php

namespace App\Api\Dto;

final class SchoolYearSummary
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $year,
        public readonly bool $isActive,
        public readonly bool $isClosed,
        public readonly int $careersCount,
        public readonly int $coursesCount,
        public readonly int $studentsCount,
    ) {
    }
}

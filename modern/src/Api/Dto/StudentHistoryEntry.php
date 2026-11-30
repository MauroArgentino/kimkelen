<?php

namespace App\Api\Dto;

/** @param array<int, StudentHistorySubject> $subjects */
final class StudentHistoryEntry
{
    public function __construct(
        public readonly int $schoolYear,
        public readonly string $career,
        public readonly int $careerYear,
        public readonly int $status,
        public readonly string $statusLabel,
        public readonly array $subjects,
    ) {
    }
}

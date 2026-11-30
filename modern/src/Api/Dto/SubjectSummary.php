<?php

namespace App\Api\Dto;

final class SubjectSummary
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $fantasyName,
        public readonly int $plansCount,
        public readonly int $coursesCount,
    ) {
    }
}

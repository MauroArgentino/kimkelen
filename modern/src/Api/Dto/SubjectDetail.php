<?php

namespace App\Api\Dto;

final class SubjectDetail
{
    /**
     * @param array<int, SubjectPlanUsage> $plans
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $fantasyName,
        public readonly int $plansCount,
        public readonly int $coursesCount,
        public readonly array $plans,
    ) {
    }
}

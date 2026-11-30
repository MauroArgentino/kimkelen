<?php

namespace App\Api\Dto;

final class SubjectPlanUsage
{
    public function __construct(
        public readonly int $careerId,
        public readonly string $careerName,
        public readonly string $planName,
        public readonly int $year,
        public readonly ?string $orientation,
    ) {
    }
}

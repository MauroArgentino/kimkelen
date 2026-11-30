<?php

namespace App\Api\Dto;

use App\Analytics\AnalyticResult;

final class AnalyticalResponse
{
    public function __construct(
        public readonly int $studentId,
        public readonly string $flavor,
        public readonly string $globalFileNumber,
        public readonly ?string $career,
        public readonly AnalyticResult $result,
    ) {
    }
}

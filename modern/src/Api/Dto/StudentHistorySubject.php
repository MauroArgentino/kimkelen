<?php

namespace App\Api\Dto;

final class StudentHistorySubject
{
    public function __construct(
        public readonly string $name,
        public readonly int $careerYear,
        public readonly ?string $mark,
        public readonly string $condition,
    ) {
    }
}

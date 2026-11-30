<?php

namespace App\Api\Dto;

final class ClassroomSummary
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?int $seatNumber,
    ) {
    }
}

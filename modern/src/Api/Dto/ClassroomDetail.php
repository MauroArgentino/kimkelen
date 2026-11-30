<?php

namespace App\Api\Dto;

final class ClassroomDetail
{
    /**
     * @param array<int, string> $resources
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?int $seatNumber,
        public readonly array $resources,
    ) {
    }
}

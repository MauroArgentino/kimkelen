<?php

namespace App\Api\Dto;

final class PaginatedStudents
{
    /** @param array<int, StudentListItem> $data */
    public function __construct(
        public readonly array $data,
        public readonly int $page,
        public readonly int $limit,
        public readonly int $total,
        public readonly int $pages,
    ) {
    }
}

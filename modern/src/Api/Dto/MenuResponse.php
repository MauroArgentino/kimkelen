<?php

namespace App\Api\Dto;

final class MenuResponse
{
    /** @param array<int, MenuItemDto> $items */
    public function __construct(
        public readonly array $items,
    ) {
    }
}

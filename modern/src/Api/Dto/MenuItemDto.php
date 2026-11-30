<?php

namespace App\Api\Dto;

/** Entrada del menú derivada de apps/backend/config/menu.yml. */
final class MenuItemDto
{
    public function __construct(
        public readonly string $title,
        public readonly string $url,
        public readonly ?string $section,
        public readonly ?string $target,
    ) {
    }
}

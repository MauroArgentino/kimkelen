<?php

namespace App\Menu;

/** Entrada visible del menú, ya resuelta a una ruta de la aplicación moderna. */
final class MenuItem
{
    public function __construct(
        public readonly string $title,
        public readonly string $url,
        public readonly ?string $section = null,
        public readonly ?string $target = null,
    ) {
    }
}

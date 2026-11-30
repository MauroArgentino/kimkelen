<?php

namespace App\Flavor;

/**
 * Un "flavor" es una personalización de Kimkëlen para una institución:
 * plantillas, traducciones, reglas de negocio y assets propios.
 *
 * El legacy elegía el flavor con la variable de entorno FLAVOR y el archivo
 * config/nc_flavor.yml. Acá se mantiene la misma variable y se registran
 * explícitamente los flavors que se van portando.
 */
final class FlavorRegistry
{
    /** @param array<string, array{label:string, description:string, legacy_path:string, title:string}> $flavors */
    public function __construct(
        private readonly array $flavors,
        private readonly string $current,
    ) {
        if (!isset($this->flavors[$this->current])) {
            throw new \InvalidArgumentException(sprintf(
                'Flavor desconocido "%s". Disponibles: %s',
                $this->current,
                implode(', ', $this->names()),
            ));
        }
    }

    /** @return array<string, array{label:string, description:string, legacy_path:string, title:string}> */
    public function all(): array
    {
        return $this->flavors;
    }

    /** @return array<int, string> */
    public function names(): array
    {
        return array_keys($this->flavors);
    }

    public function currentName(): string
    {
        return $this->current;
    }

    /** @return array{label:string, description:string, legacy_path:string, title:string} */
    public function current(): array
    {
        return $this->get($this->current);
    }

    /** @return array{label:string, description:string, legacy_path:string, title:string} */
    public function get(string $name): array
    {
        if (!isset($this->flavors[$name])) {
            throw new \InvalidArgumentException(sprintf('Flavor desconocido "%s".', $name));
        }

        return $this->flavors[$name];
    }

    public function exists(string $name): bool
    {
        return isset($this->flavors[$name]);
    }

    public function legacyPath(string $name): string
    {
        return $this->get($name)['legacy_path'];
    }
}

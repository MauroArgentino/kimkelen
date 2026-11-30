<?php

namespace App\Analytics;

/**
 * Materia de una fila del analítico, con el promedio ya calculado.
 *
 * Es un DTO: no persiste nada, solo arma la vista del certificado.
 */
final class AnalyticSubject
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $mark,
        public readonly bool $approved,
        public readonly ?string $condition = null,
        public readonly ?\DateTimeImmutable $approvedDate = null,
        public readonly ?string $schoolName = null,
    ) {
    }
}

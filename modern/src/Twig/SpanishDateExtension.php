<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/** Nombres de mes en español para el analítico (el legacy usaba sfDateHelper). */
final class SpanishDateExtension extends AbstractExtension
{
    private const MONTHS = [
        '01' => 'Enero',
        '02' => 'Febrero',
        '03' => 'Marzo',
        '04' => 'Abril',
        '05' => 'Mayo',
        '06' => 'Junio',
        '07' => 'Julio',
        '08' => 'Agosto',
        '09' => 'Septiembre',
        '10' => 'Octubre',
        '11' => 'Noviembre',
        '12' => 'Diciembre',
    ];

    public function getFilters(): array
    {
        return [
            new TwigFilter('spanish_month', $this->month(...)),
        ];
    }

    public function month(\DateTimeInterface $date): string
    {
        return self::MONTHS[$date->format('m')] ?? $date->format('F');
    }
}

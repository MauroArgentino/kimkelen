<?php

namespace App\Analytics;

/** Resultado del procesamiento de un analítico. */
final class AnalyticResult
{
    /** @param array<int, AnalyticYear> $years */
    public function __construct(
        public readonly array $years,
        public readonly ?float $totalAverage,
    ) {
    }

    public function isEmpty(): bool
    {
        return [] === $this->years;
    }
}

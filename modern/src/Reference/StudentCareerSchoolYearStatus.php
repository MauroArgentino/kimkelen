<?php

namespace App\Reference;

/** Port de lib/reference/StudentCareerSchoolYearStatus.class.php. */
final class StudentCareerSchoolYearStatus
{
    public const IN_COURSE = 0;
    public const APPROVED = 1;
    public const REPPROVED = 2;
    public const LAST_YEAR_REPPROVED = 3;
    public const WITHDRAWN = 4;
    public const WITHDRAWN_WITH_RESERVE = 5;
    public const FREE = 6;

    /** @return array<int, string> */
    public static function options(): array
    {
        return [
            self::IN_COURSE => 'Cursando',
            self::APPROVED => 'Aprobado',
            self::REPPROVED => 'Repitió',
            self::LAST_YEAR_REPPROVED => 'Repetidor del año pasado, pero cursando año lectivo actual',
            self::WITHDRAWN => 'Retirado de la institución',
            self::WITHDRAWN_WITH_RESERVE => 'Retirado de la institución con reserva de banco',
            self::FREE => 'Libre',
        ];
    }

    public static function label(?int $status): string
    {
        if (null === $status) {
            return '-';
        }

        return self::options()[$status] ?? sprintf('Estado desconocido (%d)', $status);
    }
}

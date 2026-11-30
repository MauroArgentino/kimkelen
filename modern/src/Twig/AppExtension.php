<?php

namespace App\Twig;

use App\Entity\SchoolYear;
use Doctrine\ORM\EntityManagerInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/** Funciones pequeñas que el layout legacy necesitaba del sfConfig/Peer. */
final class AppExtension extends AbstractExtension
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('current_school_year', $this->currentSchoolYear(...)),
        ];
    }

    public function currentSchoolYear(): ?int
    {
        $schoolYear = $this->em->getRepository(SchoolYear::class)->findOneBy(
            ['isActive' => true],
            ['id' => 'DESC'],
        );

        return $schoolYear?->getYear();
    }
}

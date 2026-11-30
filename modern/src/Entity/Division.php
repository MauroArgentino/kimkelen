<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'division')]
class Division
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: DivisionTitle::class)]
    #[ORM\JoinColumn(name: 'division_title_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?DivisionTitle $divisionTitle = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSchoolYear $careerSchoolYear = null;

    #[ORM\ManyToOne(targetEntity: Shift::class)]
    #[ORM\JoinColumn(name: 'shift_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Shift $shift = null;

    #[ORM\Column(name: 'year', type: Types::INTEGER, nullable: false)]
    private int $year;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getDivisionTitle(): ?DivisionTitle
    {
        return $this->divisionTitle;
    }

    public function setDivisionTitle(?DivisionTitle $divisionTitle): static
    {
        $this->divisionTitle = $divisionTitle;

        return $this;
    }

    public function getCareerSchoolYear(): ?CareerSchoolYear
    {
        return $this->careerSchoolYear;
    }

    public function setCareerSchoolYear(?CareerSchoolYear $careerSchoolYear): static
    {
        $this->careerSchoolYear = $careerSchoolYear;

        return $this;
    }

    public function getShift(): ?Shift
    {
        return $this->shift;
    }

    public function setShift(?Shift $shift): static
    {
        $this->shift = $shift;

        return $this;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function setYear(int $year): static
    {
        $this->year = $year;

        return $this;
    }
}

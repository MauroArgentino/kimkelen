<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'examination_repproved')]
class ExaminationRepproved
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255, nullable: false)]
    private string $name;

    #[ORM\Column(name: 'date_from', type: Types::DATE_IMMUTABLE, nullable: false)]
    private \DateTimeImmutable $dateFrom;

    #[ORM\Column(name: 'date_to', type: Types::DATE_IMMUTABLE, nullable: false)]
    private \DateTimeImmutable $dateTo;

    #[ORM\Column(name: 'examination_number', type: Types::INTEGER, nullable: false, options: ['default' => 1])]
    private ?int $examinationNumber = null;

    #[ORM\Column(name: 'examination_type', type: Types::INTEGER, nullable: false)]
    private int $examinationType;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SchoolYear $schoolYear = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDateFrom(): \DateTimeImmutable
    {
        return $this->dateFrom;
    }

    public function setDateFrom(\DateTimeImmutable $dateFrom): static
    {
        $this->dateFrom = $dateFrom;

        return $this;
    }

    public function getDateTo(): \DateTimeImmutable
    {
        return $this->dateTo;
    }

    public function setDateTo(\DateTimeImmutable $dateTo): static
    {
        $this->dateTo = $dateTo;

        return $this;
    }

    public function getExaminationNumber(): ?int
    {
        return $this->examinationNumber;
    }

    public function setExaminationNumber(?int $examinationNumber): static
    {
        $this->examinationNumber = $examinationNumber;

        return $this;
    }

    public function getExaminationType(): int
    {
        return $this->examinationType;
    }

    public function setExaminationType(int $examinationType): static
    {
        $this->examinationType = $examinationType;

        return $this;
    }

    public function getSchoolYear(): ?SchoolYear
    {
        return $this->schoolYear;
    }

    public function setSchoolYear(?SchoolYear $schoolYear): static
    {
        $this->schoolYear = $schoolYear;

        return $this;
    }
}

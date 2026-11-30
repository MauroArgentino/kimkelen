<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'subject_year_configuration')]
class CareerYearConfiguration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: SubjectConfiguration::class)]
    #[ORM\JoinColumn(name: 'subject_configuration_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?SubjectConfiguration $subjectConfiguration = null;

    #[ORM\Column(name: 'course_type', type: Types::INTEGER, nullable: true)]
    private ?int $courseType = null;

    #[ORM\Column(name: 'year', type: Types::INTEGER, nullable: false)]
    private int $year;

    #[ORM\Column(name: 'has_max_absence_by_period', type: Types::BOOLEAN, nullable: true, options: ['default' => 1])]
    private ?bool $hasMaxAbsenceByPeriod = null;

    #[ORM\Column(name: 'max_absences', type: Types::INTEGER, nullable: true)]
    private ?int $maxAbsences = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getSubjectConfiguration(): ?SubjectConfiguration
    {
        return $this->subjectConfiguration;
    }

    public function setSubjectConfiguration(?SubjectConfiguration $subjectConfiguration): static
    {
        $this->subjectConfiguration = $subjectConfiguration;

        return $this;
    }

    public function getCourseType(): ?int
    {
        return $this->courseType;
    }

    public function setCourseType(?int $courseType): static
    {
        $this->courseType = $courseType;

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

    public function getHasMaxAbsenceByPeriod(): ?bool
    {
        return $this->hasMaxAbsenceByPeriod;
    }

    public function setHasMaxAbsenceByPeriod(?bool $hasMaxAbsenceByPeriod): static
    {
        $this->hasMaxAbsenceByPeriod = $hasMaxAbsenceByPeriod;

        return $this;
    }

    public function getMaxAbsences(): ?int
    {
        return $this->maxAbsences;
    }

    public function setMaxAbsences(?int $maxAbsences): static
    {
        $this->maxAbsences = $maxAbsences;

        return $this;
    }
}

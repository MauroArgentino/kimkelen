<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'course_subject_configuration')]
class CourseSubjectConfiguration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CourseSubject::class)]
    #[ORM\JoinColumn(name: 'course_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?CourseSubject $courseSubject = null;

    #[ORM\ManyToOne(targetEntity: Division::class)]
    #[ORM\JoinColumn(name: 'division_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Division $division = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYearPeriod::class)]
    #[ORM\JoinColumn(name: 'career_school_year_period_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?CareerSchoolYearPeriod $careerSchoolYearPeriod = null;

    #[ORM\Column(name: 'max_absence', type: Types::FLOAT, nullable: true)]
    private ?float $maxAbsence = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getCourseSubject(): ?CourseSubject
    {
        return $this->courseSubject;
    }

    public function setCourseSubject(?CourseSubject $courseSubject): static
    {
        $this->courseSubject = $courseSubject;

        return $this;
    }

    public function getDivision(): ?Division
    {
        return $this->division;
    }

    public function setDivision(?Division $division): static
    {
        $this->division = $division;

        return $this;
    }

    public function getCareerSchoolYearPeriod(): ?CareerSchoolYearPeriod
    {
        return $this->careerSchoolYearPeriod;
    }

    public function setCareerSchoolYearPeriod(?CareerSchoolYearPeriod $careerSchoolYearPeriod): static
    {
        $this->careerSchoolYearPeriod = $careerSchoolYearPeriod;

        return $this;
    }

    public function getMaxAbsence(): ?float
    {
        return $this->maxAbsence;
    }

    public function setMaxAbsence(?float $maxAbsence): static
    {
        $this->maxAbsence = $maxAbsence;

        return $this;
    }
}

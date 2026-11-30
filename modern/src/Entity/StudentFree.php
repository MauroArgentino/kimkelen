<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_free')]
class StudentFree
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYearPeriod::class)]
    #[ORM\JoinColumn(name: 'career_school_year_period_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?CareerSchoolYearPeriod $careerSchoolYearPeriod = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_school_year_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?CareerSchoolYear $careerSchoolYear = null;

    #[ORM\ManyToOne(targetEntity: CourseSubject::class)]
    #[ORM\JoinColumn(name: 'course_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?CourseSubject $courseSubject = null;

    #[ORM\Column(name: 'is_free', type: Types::BOOLEAN, nullable: true, options: ['default' => true])]
    private ?bool $isFree = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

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

    public function getCareerSchoolYear(): ?CareerSchoolYear
    {
        return $this->careerSchoolYear;
    }

    public function setCareerSchoolYear(?CareerSchoolYear $careerSchoolYear): static
    {
        $this->careerSchoolYear = $careerSchoolYear;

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

    public function getIsFree(): ?bool
    {
        return $this->isFree;
    }

    public function setIsFree(?bool $isFree): static
    {
        $this->isFree = $isFree;

        return $this;
    }
}

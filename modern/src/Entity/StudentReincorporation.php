<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_reincorporation')]
class StudentReincorporation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYearPeriod::class)]
    #[ORM\JoinColumn(name: 'career_school_year_period_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CareerSchoolYearPeriod $careerSchoolYearPeriod = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\Column(name: 'reincorporation_days', type: Types::INTEGER, nullable: false)]
    private int $reincorporationDays;

    #[ORM\ManyToOne(targetEntity: CourseSubject::class)]
    #[ORM\JoinColumn(name: 'course_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?CourseSubject $courseSubject = null;

    #[ORM\Column(name: 'observation', type: Types::TEXT, nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

        return $this;
    }

    public function getReincorporationDays(): int
    {
        return $this->reincorporationDays;
    }

    public function setReincorporationDays(int $reincorporationDays): static
    {
        $this->reincorporationDays = $reincorporationDays;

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

    public function getObservation(): ?string
    {
        return $this->observation;
    }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_approved_career_subject')]
class StudentApprovedCareerSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(targetEntity: CareerSubject::class)]
    #[ORM\JoinColumn(name: 'career_subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CareerSubject $careerSubject = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SchoolYear $schoolYear = null;

    #[ORM\Column(name: 'mark', type: Types::DECIMAL, precision: 4, scale: 2, nullable: true)]
    private ?string $mark = null;

    #[ORM\Column(name: 'is_equivalence', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isEquivalence = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getCareerSubject(): ?CareerSubject
    {
        return $this->careerSubject;
    }

    public function setCareerSubject(?CareerSubject $careerSubject): static
    {
        $this->careerSubject = $careerSubject;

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

    public function getSchoolYear(): ?SchoolYear
    {
        return $this->schoolYear;
    }

    public function setSchoolYear(?SchoolYear $schoolYear): static
    {
        $this->schoolYear = $schoolYear;

        return $this;
    }

    public function getMark(): ?string
    {
        return $this->mark;
    }

    public function setMark(?string $mark): static
    {
        $this->mark = $mark;

        return $this;
    }

    public function getIsEquivalence(): ?bool
    {
        return $this->isEquivalence;
    }

    public function setIsEquivalence(?bool $isEquivalence): static
    {
        $this->isEquivalence = $isEquivalence;

        return $this;
    }
}

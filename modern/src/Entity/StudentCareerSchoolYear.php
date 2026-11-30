<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_career_school_year')]
class StudentCareerSchoolYear
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSchoolYear $careerSchoolYear = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Student $student = null;

    #[ORM\Column(name: 'year', type: Types::INTEGER, nullable: false)]
    private int $year;

    #[ORM\Column(name: 'status', type: Types::INTEGER, nullable: true, options: ['default' => 0])]
    private ?int $status = null;

    #[ORM\Column(name: 'is_processed', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isProcessed = null;

    #[ORM\Column(name: 'change_status_motive_id', type: Types::INTEGER, nullable: true, options: ['default' => null])]
    private ?int $changeStatusMotiveId = null;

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

    public function getCareerSchoolYear(): ?CareerSchoolYear
    {
        return $this->careerSchoolYear;
    }

    public function setCareerSchoolYear(?CareerSchoolYear $careerSchoolYear): static
    {
        $this->careerSchoolYear = $careerSchoolYear;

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

    public function getYear(): int
    {
        return $this->year;
    }

    public function setYear(int $year): static
    {
        $this->year = $year;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getIsProcessed(): ?bool
    {
        return $this->isProcessed;
    }

    public function setIsProcessed(?bool $isProcessed): static
    {
        $this->isProcessed = $isProcessed;

        return $this;
    }

    public function getChangeStatusMotiveId(): ?int
    {
        return $this->changeStatusMotiveId;
    }

    public function setChangeStatusMotiveId(?int $changeStatusMotiveId): static
    {
        $this->changeStatusMotiveId = $changeStatusMotiveId;

        return $this;
    }
}

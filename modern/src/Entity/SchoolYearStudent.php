<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'school_year_student')]
class SchoolYearStudent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SchoolYear $schoolYear = null;

    #[ORM\ManyToOne(targetEntity: Shift::class)]
    #[ORM\JoinColumn(name: 'shift_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Shift $shift = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'health_info', type: Types::STRING, length: 50, nullable: false, options: ['default' => 'No entregado'])]
    private ?string $healthInfo = null;

    #[ORM\Column(name: 'date_health_info', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateHealthInfo = null;

    #[ORM\Column(name: 'is_deleted', type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private ?bool $isDeleted = null;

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

    public function getSchoolYear(): ?SchoolYear
    {
        return $this->schoolYear;
    }

    public function setSchoolYear(?SchoolYear $schoolYear): static
    {
        $this->schoolYear = $schoolYear;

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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getHealthInfo(): ?string
    {
        return $this->healthInfo;
    }

    public function setHealthInfo(?string $healthInfo): static
    {
        $this->healthInfo = $healthInfo;

        return $this;
    }

    public function getDateHealthInfo(): ?\DateTimeImmutable
    {
        return $this->dateHealthInfo;
    }

    public function setDateHealthInfo(?\DateTimeImmutable $dateHealthInfo): static
    {
        $this->dateHealthInfo = $dateHealthInfo;

        return $this;
    }

    public function getIsDeleted(): ?bool
    {
        return $this->isDeleted;
    }

    public function setIsDeleted(?bool $isDeleted): static
    {
        $this->isDeleted = $isDeleted;

        return $this;
    }
}

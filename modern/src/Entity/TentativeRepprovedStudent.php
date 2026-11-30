<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'tentative_repproved_student')]
class TentativeRepprovedStudent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: StudentCareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'student_career_school_year_id', referencedColumnName: 'id', nullable: false)]
    private ?StudentCareerSchoolYear $studentCareerSchoolYear = null;

    #[ORM\Column(name: 'is_deleted', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getStudentCareerSchoolYear(): ?StudentCareerSchoolYear
    {
        return $this->studentCareerSchoolYear;
    }

    public function setStudentCareerSchoolYear(?StudentCareerSchoolYear $studentCareerSchoolYear): static
    {
        $this->studentCareerSchoolYear = $studentCareerSchoolYear;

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

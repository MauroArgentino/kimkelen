<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'student_career_subject_allowed_pathway')]
class StudentCareerSubjectAllowedPathway
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'career_subject_id', type: Types::INTEGER, nullable: false)]
    private int $careerSubjectId;

    #[ORM\Column(name: 'student_id', type: Types::INTEGER, nullable: false)]
    private int $studentId;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getCareerSubjectId(): int
    {
        return $this->careerSubjectId;
    }

    public function setCareerSubjectId(int $careerSubjectId): static
    {
        $this->careerSubjectId = $careerSubjectId;

        return $this;
    }

    public function getStudentId(): int
    {
        return $this->studentId;
    }

    public function setStudentId(int $studentId): static
    {
        $this->studentId = $studentId;

        return $this;
    }
}

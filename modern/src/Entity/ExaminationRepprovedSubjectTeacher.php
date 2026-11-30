<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'examination_repproved_subject_teacher')]
class ExaminationRepprovedSubjectTeacher
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'examination_repproved_subject_id', type: Types::INTEGER, nullable: false)]
    private int $examinationRepprovedSubjectId;

    #[ORM\Column(name: 'teacher_id', type: Types::INTEGER, nullable: false)]
    private int $teacherId;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getExaminationRepprovedSubjectId(): int
    {
        return $this->examinationRepprovedSubjectId;
    }

    public function setExaminationRepprovedSubjectId(int $examinationRepprovedSubjectId): static
    {
        $this->examinationRepprovedSubjectId = $examinationRepprovedSubjectId;

        return $this;
    }

    public function getTeacherId(): int
    {
        return $this->teacherId;
    }

    public function setTeacherId(int $teacherId): static
    {
        $this->teacherId = $teacherId;

        return $this;
    }
}

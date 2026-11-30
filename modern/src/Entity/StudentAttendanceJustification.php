<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_attendance_justification')]
class StudentAttendanceJustification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: JustificationType::class)]
    #[ORM\JoinColumn(name: 'justification_type_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?JustificationType $justificationType = null;

    #[ORM\Column(name: 'observation', type: Types::TEXT, nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(name: 'document', type: Types::STRING, length: 255, nullable: true)]
    private ?string $document = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getJustificationType(): ?JustificationType
    {
        return $this->justificationType;
    }

    public function setJustificationType(?JustificationType $justificationType): static
    {
        $this->justificationType = $justificationType;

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

    public function getDocument(): ?string
    {
        return $this->document;
    }

    public function setDocument(?string $document): static
    {
        $this->document = $document;

        return $this;
    }
}

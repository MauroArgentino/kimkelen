<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'examination_repproved_subject')]
class ExaminationRepprovedSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: ExaminationRepproved::class)]
    #[ORM\JoinColumn(name: 'examination_repproved_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?ExaminationRepproved $examinationRepproved = null;

    #[ORM\ManyToOne(targetEntity: CareerSubject::class)]
    #[ORM\JoinColumn(name: 'career_subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CareerSubject $careerSubject = null;

    #[ORM\Column(name: 'is_closed', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isClosed = null;

    #[ORM\Column(name: 'date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getExaminationRepproved(): ?ExaminationRepproved
    {
        return $this->examinationRepproved;
    }

    public function setExaminationRepproved(?ExaminationRepproved $examinationRepproved): static
    {
        $this->examinationRepproved = $examinationRepproved;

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

    public function getIsClosed(): ?bool
    {
        return $this->isClosed;
    }

    public function setIsClosed(?bool $isClosed): static
    {
        $this->isClosed = $isClosed;

        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(?\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }
}

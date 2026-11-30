<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'examination_subject')]
class ExaminationSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Examination::class)]
    #[ORM\JoinColumn(name: 'examination_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Examination $examination = null;

    #[ORM\ManyToOne(targetEntity: CareerSubjectSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_subject_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CareerSubjectSchoolYear $careerSubjectSchoolYear = null;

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

    public function getExamination(): ?Examination
    {
        return $this->examination;
    }

    public function setExamination(?Examination $examination): static
    {
        $this->examination = $examination;

        return $this;
    }

    public function getCareerSubjectSchoolYear(): ?CareerSubjectSchoolYear
    {
        return $this->careerSubjectSchoolYear;
    }

    public function setCareerSubjectSchoolYear(?CareerSubjectSchoolYear $careerSubjectSchoolYear): static
    {
        $this->careerSubjectSchoolYear = $careerSubjectSchoolYear;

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

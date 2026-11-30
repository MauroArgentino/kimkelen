<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'course')]
class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'starts_at', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $startsAt = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255, nullable: false)]
    private string $name;

    #[ORM\Column(name: 'quota', type: Types::INTEGER, nullable: true)]
    private ?int $quota = null;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SchoolYear $schoolYear = null;

    #[ORM\ManyToOne(targetEntity: Division::class)]
    #[ORM\JoinColumn(name: 'division_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Division $division = null;

    #[ORM\ManyToOne(targetEntity: Division::class)]
    #[ORM\JoinColumn(name: 'related_division_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    private ?Division $relatedDivision = null;

    #[ORM\Column(name: 'is_closed', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isClosed = null;

    #[ORM\Column(name: 'current_period', type: Types::INTEGER, nullable: true, options: ['default' => 1])]
    private ?int $currentPeriod = null;

    #[ORM\Column(name: 'is_pathway', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isPathway = null;

    #[ORM\Column(name: 'evaluation_date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $evaluationDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getStartsAt(): ?\DateTimeImmutable
    {
        return $this->startsAt;
    }

    public function setStartsAt(?\DateTimeImmutable $startsAt): static
    {
        $this->startsAt = $startsAt;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getQuota(): ?int
    {
        return $this->quota;
    }

    public function setQuota(?int $quota): static
    {
        $this->quota = $quota;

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

    public function getDivision(): ?Division
    {
        return $this->division;
    }

    public function setDivision(?Division $division): static
    {
        $this->division = $division;

        return $this;
    }

    public function getRelatedDivision(): ?Division
    {
        return $this->relatedDivision;
    }

    public function setRelatedDivision(?Division $relatedDivision): static
    {
        $this->relatedDivision = $relatedDivision;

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

    public function getCurrentPeriod(): ?int
    {
        return $this->currentPeriod;
    }

    public function setCurrentPeriod(?int $currentPeriod): static
    {
        $this->currentPeriod = $currentPeriod;

        return $this;
    }

    public function getIsPathway(): ?bool
    {
        return $this->isPathway;
    }

    public function setIsPathway(?bool $isPathway): static
    {
        $this->isPathway = $isPathway;

        return $this;
    }

    public function getEvaluationDate(): ?\DateTimeImmutable
    {
        return $this->evaluationDate;
    }

    public function setEvaluationDate(?\DateTimeImmutable $evaluationDate): static
    {
        $this->evaluationDate = $evaluationDate;

        return $this;
    }
}

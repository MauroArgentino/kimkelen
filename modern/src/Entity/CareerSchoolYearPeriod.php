<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'career_school_year_period')]
class CareerSchoolYearPeriod
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255, nullable: false)]
    private string $name;

    #[ORM\Column(name: 'short_name', type: Types::STRING, length: 255, nullable: false)]
    private string $shortName;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSchoolYear $careerSchoolYear = null;

    #[ORM\Column(name: 'start_at', type: Types::DATE_IMMUTABLE, nullable: false)]
    private \DateTimeImmutable $startAt;

    #[ORM\Column(name: 'end_at', type: Types::DATE_IMMUTABLE, nullable: false)]
    private \DateTimeImmutable $endAt;

    #[ORM\Column(name: 'is_closed', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isClosed = null;

    #[ORM\Column(name: 'course_type', type: Types::INTEGER, nullable: true)]
    private ?int $courseType = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYearPeriod::class)]
    #[ORM\JoinColumn(name: 'career_school_year_period_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?CareerSchoolYearPeriod $careerSchoolYearPeriod = null;

    #[ORM\Column(name: 'max_absences', type: Types::INTEGER, nullable: true)]
    private ?int $maxAbsences = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getShortName(): string
    {
        return $this->shortName;
    }

    public function setShortName(string $shortName): static
    {
        $this->shortName = $shortName;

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

    public function getStartAt(): \DateTimeImmutable
    {
        return $this->startAt;
    }

    public function setStartAt(\DateTimeImmutable $startAt): static
    {
        $this->startAt = $startAt;

        return $this;
    }

    public function getEndAt(): \DateTimeImmutable
    {
        return $this->endAt;
    }

    public function setEndAt(\DateTimeImmutable $endAt): static
    {
        $this->endAt = $endAt;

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

    public function getCourseType(): ?int
    {
        return $this->courseType;
    }

    public function setCourseType(?int $courseType): static
    {
        $this->courseType = $courseType;

        return $this;
    }

    public function getCareerSchoolYearPeriod(): ?CareerSchoolYearPeriod
    {
        return $this->careerSchoolYearPeriod;
    }

    public function setCareerSchoolYearPeriod(?CareerSchoolYearPeriod $careerSchoolYearPeriod): static
    {
        $this->careerSchoolYearPeriod = $careerSchoolYearPeriod;

        return $this;
    }

    public function getMaxAbsences(): ?int
    {
        return $this->maxAbsences;
    }

    public function setMaxAbsences(?int $maxAbsences): static
    {
        $this->maxAbsences = $maxAbsences;

        return $this;
    }
}

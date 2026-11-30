<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_career_school_year_conduct')]
class StudentCareerSchoolYearConduct
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: StudentCareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'student_career_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?StudentCareerSchoolYear $studentCareerSchoolYear = null;

    #[ORM\ManyToOne(targetEntity: Conduct::class)]
    #[ORM\JoinColumn(name: 'conduct_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Conduct $conduct = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYearPeriod::class)]
    #[ORM\JoinColumn(name: 'career_school_year_period_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CareerSchoolYearPeriod $careerSchoolYearPeriod = null;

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

    public function getConduct(): ?Conduct
    {
        return $this->conduct;
    }

    public function setConduct(?Conduct $conduct): static
    {
        $this->conduct = $conduct;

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
}

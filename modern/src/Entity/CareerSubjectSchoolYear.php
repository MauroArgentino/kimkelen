<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'career_subject_school_year')]
class CareerSubjectSchoolYear
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSchoolYear $careerSchoolYear = null;

    #[ORM\ManyToOne(targetEntity: CareerSubject::class)]
    #[ORM\JoinColumn(name: 'career_subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CareerSubject $careerSubject = null;

    #[ORM\ManyToOne(targetEntity: SubjectConfiguration::class)]
    #[ORM\JoinColumn(name: 'subject_configuration_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    private ?SubjectConfiguration $subjectConfiguration = null;

    #[ORM\Column(name: 'index_sort', type: Types::INTEGER, nullable: true, options: ['default' => 0])]
    private ?int $indexSort = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getCareerSubject(): ?CareerSubject
    {
        return $this->careerSubject;
    }

    public function setCareerSubject(?CareerSubject $careerSubject): static
    {
        $this->careerSubject = $careerSubject;

        return $this;
    }

    public function getSubjectConfiguration(): ?SubjectConfiguration
    {
        return $this->subjectConfiguration;
    }

    public function setSubjectConfiguration(?SubjectConfiguration $subjectConfiguration): static
    {
        $this->subjectConfiguration = $subjectConfiguration;

        return $this;
    }

    public function getIndexSort(): ?int
    {
        return $this->indexSort;
    }

    public function setIndexSort(?int $indexSort): static
    {
        $this->indexSort = $indexSort;

        return $this;
    }
}

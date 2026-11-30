<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'career_school_year')]
class CareerSchoolYear
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SchoolYear $schoolYear = null;

    #[ORM\ManyToOne(targetEntity: Career::class)]
    #[ORM\JoinColumn(name: 'career_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Career $career = null;

    #[ORM\ManyToOne(targetEntity: SubjectConfiguration::class)]
    #[ORM\JoinColumn(name: 'subject_configuration_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SubjectConfiguration $subjectConfiguration = null;

    #[ORM\Column(name: 'is_processed', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isProcessed = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getCareer(): ?Career
    {
        return $this->career;
    }

    public function setCareer(?Career $career): static
    {
        $this->career = $career;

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

    public function getIsProcessed(): ?bool
    {
        return $this->isProcessed;
    }

    public function setIsProcessed(?bool $isProcessed): static
    {
        $this->isProcessed = $isProcessed;

        return $this;
    }
}

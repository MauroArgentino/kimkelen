<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'optional_career_subject')]
class OptionalCareerSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CareerSubjectSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_subject_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSubjectSchoolYear $careerSubjectSchoolYear = null;

    #[ORM\ManyToOne(targetEntity: CareerSubjectSchoolYear::class)]
    #[ORM\JoinColumn(name: 'choice_career_subject_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSubjectSchoolYear $choiceCareerSubjectSchoolYear = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getChoiceCareerSubjectSchoolYear(): ?CareerSubjectSchoolYear
    {
        return $this->choiceCareerSubjectSchoolYear;
    }

    public function setChoiceCareerSubjectSchoolYear(?CareerSubjectSchoolYear $choiceCareerSubjectSchoolYear): static
    {
        $this->choiceCareerSubjectSchoolYear = $choiceCareerSubjectSchoolYear;

        return $this;
    }
}

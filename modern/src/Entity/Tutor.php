<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'tutor')]
class Tutor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(name: 'person_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Person $person = null;

    #[ORM\ManyToOne(targetEntity: Occupation::class)]
    #[ORM\JoinColumn(name: 'occupation_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Occupation $occupation = null;

    #[ORM\ManyToOne(targetEntity: TutorType::class)]
    #[ORM\JoinColumn(name: 'tutor_type_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?TutorType $tutorType = null;

    #[ORM\ManyToOne(targetEntity: OccupationCategory::class)]
    #[ORM\JoinColumn(name: 'occupation_category_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?OccupationCategory $occupationCategory = null;

    #[ORM\ManyToOne(targetEntity: Study::class)]
    #[ORM\JoinColumn(name: 'study_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Study $study = null;

    #[ORM\Column(name: 'is_alive', type: Types::BOOLEAN, nullable: true, options: ['default' => true])]
    private ?bool $isAlive = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getPerson(): ?Person
    {
        return $this->person;
    }

    public function setPerson(?Person $person): static
    {
        $this->person = $person;

        return $this;
    }

    public function getOccupation(): ?Occupation
    {
        return $this->occupation;
    }

    public function setOccupation(?Occupation $occupation): static
    {
        $this->occupation = $occupation;

        return $this;
    }

    public function getTutorType(): ?TutorType
    {
        return $this->tutorType;
    }

    public function setTutorType(?TutorType $tutorType): static
    {
        $this->tutorType = $tutorType;

        return $this;
    }

    public function getOccupationCategory(): ?OccupationCategory
    {
        return $this->occupationCategory;
    }

    public function setOccupationCategory(?OccupationCategory $occupationCategory): static
    {
        $this->occupationCategory = $occupationCategory;

        return $this;
    }

    public function getStudy(): ?Study
    {
        return $this->study;
    }

    public function setStudy(?Study $study): static
    {
        $this->study = $study;

        return $this;
    }

    public function getIsAlive(): ?bool
    {
        return $this->isAlive;
    }

    public function setIsAlive(?bool $isAlive): static
    {
        $this->isAlive = $isAlive;

        return $this;
    }
}

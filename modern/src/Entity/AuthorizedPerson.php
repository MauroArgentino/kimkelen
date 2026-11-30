<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'authorized_person')]
class AuthorizedPerson
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(name: 'person_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Person $person = null;

    #[ORM\ManyToOne(targetEntity: FamilyRelationship::class)]
    #[ORM\JoinColumn(name: 'family_relationship_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?FamilyRelationship $familyRelationship = null;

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

    public function getFamilyRelationship(): ?FamilyRelationship
    {
        return $this->familyRelationship;
    }

    public function setFamilyRelationship(?FamilyRelationship $familyRelationship): static
    {
        $this->familyRelationship = $familyRelationship;

        return $this;
    }
}

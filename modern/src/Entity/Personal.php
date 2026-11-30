<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'personal')]
class Personal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(name: 'person_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Person $person = null;

    #[ORM\Column(name: 'salary', type: Types::FLOAT, nullable: true)]
    private ?float $salary = null;

    #[ORM\Column(name: 'aging_institution', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $agingInstitution = null;

    #[ORM\Column(name: 'file_number', type: Types::INTEGER, nullable: true)]
    private ?int $fileNumber = null;

    #[ORM\Column(name: 'personal_type', type: Types::INTEGER, nullable: true, options: ['default' => 1])]
    private ?int $personalType = null;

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

    public function getSalary(): ?float
    {
        return $this->salary;
    }

    public function setSalary(?float $salary): static
    {
        $this->salary = $salary;

        return $this;
    }

    public function getAgingInstitution(): ?\DateTimeImmutable
    {
        return $this->agingInstitution;
    }

    public function setAgingInstitution(?\DateTimeImmutable $agingInstitution): static
    {
        $this->agingInstitution = $agingInstitution;

        return $this;
    }

    public function getFileNumber(): ?int
    {
        return $this->fileNumber;
    }

    public function setFileNumber(?int $fileNumber): static
    {
        $this->fileNumber = $fileNumber;

        return $this;
    }

    public function getPersonalType(): ?int
    {
        return $this->personalType;
    }

    public function setPersonalType(?int $personalType): static
    {
        $this->personalType = $personalType;

        return $this;
    }
}

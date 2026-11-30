<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_authorized_person')]
class StudentAuthorizedPerson
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: AuthorizedPerson::class)]
    #[ORM\JoinColumn(name: 'authorized_person_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?AuthorizedPerson $authorizedPerson = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Student $student = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getAuthorizedPerson(): ?AuthorizedPerson
    {
        return $this->authorizedPerson;
    }

    public function setAuthorizedPerson(?AuthorizedPerson $authorizedPerson): static
    {
        $this->authorizedPerson = $authorizedPerson;

        return $this;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

        return $this;
    }
}

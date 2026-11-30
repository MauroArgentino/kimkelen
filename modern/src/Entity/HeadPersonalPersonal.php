<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'head_personal_personal')]
class HeadPersonalPersonal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Personal::class)]
    #[ORM\JoinColumn(name: 'head_personal_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Personal $headPersonal = null;

    #[ORM\ManyToOne(targetEntity: Personal::class)]
    #[ORM\JoinColumn(name: 'personal_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Personal $personal = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getHeadPersonal(): ?Personal
    {
        return $this->headPersonal;
    }

    public function setHeadPersonal(?Personal $headPersonal): static
    {
        $this->headPersonal = $headPersonal;

        return $this;
    }

    public function getPersonal(): ?Personal
    {
        return $this->personal;
    }

    public function setPersonal(?Personal $personal): static
    {
        $this->personal = $personal;

        return $this;
    }
}

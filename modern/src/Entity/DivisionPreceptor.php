<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'division_preceptor')]
class DivisionPreceptor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Personal::class)]
    #[ORM\JoinColumn(name: 'preceptor_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Personal $preceptor = null;

    #[ORM\ManyToOne(targetEntity: Division::class)]
    #[ORM\JoinColumn(name: 'division_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Division $division = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getPreceptor(): ?Personal
    {
        return $this->preceptor;
    }

    public function setPreceptor(?Personal $preceptor): static
    {
        $this->preceptor = $preceptor;

        return $this;
    }

    public function getDivision(): ?Division
    {
        return $this->division;
    }

    public function setDivision(?Division $division): static
    {
        $this->division = $division;

        return $this;
    }
}

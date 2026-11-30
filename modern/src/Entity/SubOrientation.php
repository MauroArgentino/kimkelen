<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'sub_orientation')]
class SubOrientation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255, nullable: false)]
    private string $name;

    #[ORM\ManyToOne(targetEntity: Orientation::class)]
    #[ORM\JoinColumn(name: 'orientation_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Orientation $orientation = null;

    #[ORM\Column(name: 'araucano_code', type: Types::INTEGER, nullable: true)]
    private ?int $araucanoCode = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getOrientation(): ?Orientation
    {
        return $this->orientation;
    }

    public function setOrientation(?Orientation $orientation): static
    {
        $this->orientation = $orientation;

        return $this;
    }

    public function getAraucanoCode(): ?int
    {
        return $this->araucanoCode;
    }

    public function setAraucanoCode(?int $araucanoCode): static
    {
        $this->araucanoCode = $araucanoCode;

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'origin_school')]
class OriginSchool
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255, nullable: false)]
    private string $name;

    #[ORM\Column(name: 'email', type: Types::STRING, length: 80, nullable: false)]
    private string $email;

    #[ORM\Column(name: 'phone', type: Types::STRING, length: 25, nullable: false)]
    private string $phone;

    #[ORM\Column(name: 'cue', type: Types::INTEGER, nullable: false)]
    private int $cue;

    #[ORM\Column(name: 'sector', type: Types::INTEGER, nullable: false)]
    private int $sector;

    #[ORM\Column(name: 'field', type: Types::INTEGER, nullable: false)]
    private int $field;

    #[ORM\Column(name: 'address', type: Types::STRING, length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(name: 'city_id', type: Types::INTEGER, nullable: false)]
    private int $cityId;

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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getCue(): int
    {
        return $this->cue;
    }

    public function setCue(int $cue): static
    {
        $this->cue = $cue;

        return $this;
    }

    public function getSector(): int
    {
        return $this->sector;
    }

    public function setSector(int $sector): static
    {
        $this->sector = $sector;

        return $this;
    }

    public function getField(): int
    {
        return $this->field;
    }

    public function setField(int $field): static
    {
        $this->field = $field;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getCityId(): int
    {
        return $this->cityId;
    }

    public function setCityId(int $cityId): static
    {
        $this->cityId = $cityId;

        return $this;
    }
}

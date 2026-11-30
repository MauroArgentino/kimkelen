<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'career')]
class Career
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'file_number_sequence', type: Types::BIGINT, nullable: false, options: ['default' => 1])]
    private ?int $fileNumberSequence = null;

    #[ORM\Column(name: 'plan_name', type: Types::STRING, length: 255, nullable: false)]
    private string $planName;

    #[ORM\Column(name: 'quantity_years', type: Types::INTEGER, nullable: false)]
    private int $quantityYears;

    #[ORM\Column(name: 'career_name', type: Types::STRING, length: 255, nullable: false)]
    private string $careerName;

    #[ORM\Column(name: 'resolution_number', type: Types::STRING, length: 255, nullable: true)]
    private ?string $resolutionNumber = null;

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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getFileNumberSequence(): ?int
    {
        return $this->fileNumberSequence;
    }

    public function setFileNumberSequence(?int $fileNumberSequence): static
    {
        $this->fileNumberSequence = $fileNumberSequence;

        return $this;
    }

    public function getPlanName(): string
    {
        return $this->planName;
    }

    public function setPlanName(string $planName): static
    {
        $this->planName = $planName;

        return $this;
    }

    public function getQuantityYears(): int
    {
        return $this->quantityYears;
    }

    public function setQuantityYears(int $quantityYears): static
    {
        $this->quantityYears = $quantityYears;

        return $this;
    }

    public function getCareerName(): string
    {
        return $this->careerName;
    }

    public function setCareerName(string $careerName): static
    {
        $this->careerName = $careerName;

        return $this;
    }

    public function getResolutionNumber(): ?string
    {
        return $this->resolutionNumber;
    }

    public function setResolutionNumber(?string $resolutionNumber): static
    {
        $this->resolutionNumber = $resolutionNumber;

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

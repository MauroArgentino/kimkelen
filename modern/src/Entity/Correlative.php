<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'correlative')]
class Correlative
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: CareerSubject::class)]
    #[ORM\JoinColumn(name: 'career_subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSubject $careerSubject = null;

    #[ORM\ManyToOne(targetEntity: CareerSubject::class)]
    #[ORM\JoinColumn(name: 'correlative_career_subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSubject $correlativeCareerSubject = null;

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

    public function getCareerSubject(): ?CareerSubject
    {
        return $this->careerSubject;
    }

    public function setCareerSubject(?CareerSubject $careerSubject): static
    {
        $this->careerSubject = $careerSubject;

        return $this;
    }

    public function getCorrelativeCareerSubject(): ?CareerSubject
    {
        return $this->correlativeCareerSubject;
    }

    public function setCorrelativeCareerSubject(?CareerSubject $correlativeCareerSubject): static
    {
        $this->correlativeCareerSubject = $correlativeCareerSubject;

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'career_subject')]
class CareerSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: Career::class)]
    #[ORM\JoinColumn(name: 'career_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Career $career = null;

    #[ORM\ManyToOne(targetEntity: Subject::class)]
    #[ORM\JoinColumn(name: 'subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Subject $subject = null;

    #[ORM\Column(name: 'year', type: Types::INTEGER, nullable: false)]
    private int $year;

    #[ORM\Column(name: 'has_options', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $hasOptions = null;

    #[ORM\Column(name: 'is_option', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isOption = null;

    #[ORM\ManyToOne(targetEntity: Orientation::class)]
    #[ORM\JoinColumn(name: 'orientation_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Orientation $orientation = null;

    #[ORM\ManyToOne(targetEntity: SubOrientation::class)]
    #[ORM\JoinColumn(name: 'sub_orientation_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?SubOrientation $subOrientation = null;

    #[ORM\Column(name: 'has_correlative_previous_year', type: Types::BOOLEAN, nullable: true, options: ['default' => true])]
    private ?bool $hasCorrelativePreviousYear = null;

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

    public function getCareer(): ?Career
    {
        return $this->career;
    }

    public function setCareer(?Career $career): static
    {
        $this->career = $career;

        return $this;
    }

    public function getSubject(): ?Subject
    {
        return $this->subject;
    }

    public function setSubject(?Subject $subject): static
    {
        $this->subject = $subject;

        return $this;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function setYear(int $year): static
    {
        $this->year = $year;

        return $this;
    }

    public function getHasOptions(): ?bool
    {
        return $this->hasOptions;
    }

    public function setHasOptions(?bool $hasOptions): static
    {
        $this->hasOptions = $hasOptions;

        return $this;
    }

    public function getIsOption(): ?bool
    {
        return $this->isOption;
    }

    public function setIsOption(?bool $isOption): static
    {
        $this->isOption = $isOption;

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

    public function getSubOrientation(): ?SubOrientation
    {
        return $this->subOrientation;
    }

    public function setSubOrientation(?SubOrientation $subOrientation): static
    {
        $this->subOrientation = $subOrientation;

        return $this;
    }

    public function getHasCorrelativePreviousYear(): ?bool
    {
        return $this->hasCorrelativePreviousYear;
    }

    public function setHasCorrelativePreviousYear(?bool $hasCorrelativePreviousYear): static
    {
        $this->hasCorrelativePreviousYear = $hasCorrelativePreviousYear;

        return $this;
    }
}

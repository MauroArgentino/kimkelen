<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'record_detail')]
class RecordDetail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(targetEntity: Record::class)]
    #[ORM\JoinColumn(name: 'record_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Record $record = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\Column(name: 'division', type: Types::STRING, length: 20, nullable: true)]
    private ?string $division = null;

    #[ORM\Column(name: 'owes_correlative', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $owesCorrelative = null;

    #[ORM\Column(name: 'partial_marks', type: Types::STRING, length: 255, nullable: true)]
    private ?string $partialMarks = null;

    #[ORM\Column(name: 'mark', type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $mark = null;

    #[ORM\Column(name: 'is_absent', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isAbsent = null;

    #[ORM\Column(name: 'result', type: Types::INTEGER, nullable: false)]
    private int $result;

    #[ORM\Column(name: 'is_not_averageable', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isNotAverageable = null;

    #[ORM\Column(name: 'line', type: Types::INTEGER, nullable: true)]
    private ?int $line = null;

    #[ORM\Column(name: 'sheet', type: Types::INTEGER, nullable: false)]
    private int $sheet;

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

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getRecord(): ?Record
    {
        return $this->record;
    }

    public function setRecord(?Record $record): static
    {
        $this->record = $record;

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

    public function getDivision(): ?string
    {
        return $this->division;
    }

    public function setDivision(?string $division): static
    {
        $this->division = $division;

        return $this;
    }

    public function getOwesCorrelative(): ?bool
    {
        return $this->owesCorrelative;
    }

    public function setOwesCorrelative(?bool $owesCorrelative): static
    {
        $this->owesCorrelative = $owesCorrelative;

        return $this;
    }

    public function getPartialMarks(): ?string
    {
        return $this->partialMarks;
    }

    public function setPartialMarks(?string $partialMarks): static
    {
        $this->partialMarks = $partialMarks;

        return $this;
    }

    public function getMark(): ?string
    {
        return $this->mark;
    }

    public function setMark(?string $mark): static
    {
        $this->mark = $mark;

        return $this;
    }

    public function getIsAbsent(): ?bool
    {
        return $this->isAbsent;
    }

    public function setIsAbsent(?bool $isAbsent): static
    {
        $this->isAbsent = $isAbsent;

        return $this;
    }

    public function getResult(): int
    {
        return $this->result;
    }

    public function setResult(int $result): static
    {
        $this->result = $result;

        return $this;
    }

    public function getIsNotAverageable(): ?bool
    {
        return $this->isNotAverageable;
    }

    public function setIsNotAverageable(?bool $isNotAverageable): static
    {
        $this->isNotAverageable = $isNotAverageable;

        return $this;
    }

    public function getLine(): ?int
    {
        return $this->line;
    }

    public function setLine(?int $line): static
    {
        $this->line = $line;

        return $this;
    }

    public function getSheet(): int
    {
        return $this->sheet;
    }

    public function setSheet(int $sheet): static
    {
        $this->sheet = $sheet;

        return $this;
    }
}

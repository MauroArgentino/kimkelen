<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'record_sheet')]
class RecordSheet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Record::class)]
    #[ORM\JoinColumn(name: 'record_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Record $record = null;

    #[ORM\Column(name: 'sheet', type: Types::INTEGER, nullable: false)]
    private int $sheet;

    #[ORM\Column(name: 'physical_sheet', type: Types::INTEGER, nullable: true)]
    private ?int $physicalSheet = null;

    #[ORM\ManyToOne(targetEntity: Book::class)]
    #[ORM\JoinColumn(name: 'book_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Book $book = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getSheet(): int
    {
        return $this->sheet;
    }

    public function setSheet(int $sheet): static
    {
        $this->sheet = $sheet;

        return $this;
    }

    public function getPhysicalSheet(): ?int
    {
        return $this->physicalSheet;
    }

    public function setPhysicalSheet(?int $physicalSheet): static
    {
        $this->physicalSheet = $physicalSheet;

        return $this;
    }

    public function getBook(): ?Book
    {
        return $this->book;
    }

    public function setBook(?Book $book): static
    {
        $this->book = $book;

        return $this;
    }
}

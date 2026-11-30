<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'record')]
class Record
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'record_type', type: Types::INTEGER, nullable: false)]
    private int $recordType;

    #[ORM\Column(name: 'course_origin_id', type: Types::INTEGER, nullable: false)]
    private int $courseOriginId;

    #[ORM\Column(name: 'total_marks', type: Types::INTEGER, nullable: true)]
    private ?int $totalMarks = null;

    #[ORM\Column(name: 'lines', type: Types::INTEGER, nullable: false)]
    private int $lines;

    #[ORM\Column(name: 'status', type: Types::INTEGER, nullable: false)]
    private int $status;

    #[ORM\Column(name: 'teachers', type: Types::STRING, length: 255, nullable: true)]
    private ?string $teachers = null;

    #[ORM\Column(name: 'username', type: Types::STRING, length: 100, nullable: false)]
    private string $username;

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

    public function getRecordType(): int
    {
        return $this->recordType;
    }

    public function setRecordType(int $recordType): static
    {
        $this->recordType = $recordType;

        return $this;
    }

    public function getCourseOriginId(): int
    {
        return $this->courseOriginId;
    }

    public function setCourseOriginId(int $courseOriginId): static
    {
        $this->courseOriginId = $courseOriginId;

        return $this;
    }

    public function getTotalMarks(): ?int
    {
        return $this->totalMarks;
    }

    public function setTotalMarks(?int $totalMarks): static
    {
        $this->totalMarks = $totalMarks;

        return $this;
    }

    public function getLines(): int
    {
        return $this->lines;
    }

    public function setLines(int $lines): static
    {
        $this->lines = $lines;

        return $this;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getTeachers(): ?string
    {
        return $this->teachers;
    }

    public function setTeachers(?string $teachers): static
    {
        $this->teachers = $teachers;

        return $this;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }
}

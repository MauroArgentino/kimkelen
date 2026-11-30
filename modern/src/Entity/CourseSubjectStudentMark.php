<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'course_subject_student_mark')]
class CourseSubjectStudentMark
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: CourseSubjectStudent::class)]
    #[ORM\JoinColumn(name: 'course_subject_student_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CourseSubjectStudent $courseSubjectStudent = null;

    #[ORM\Column(name: 'mark_number', type: Types::INTEGER, nullable: false)]
    private int $markNumber;

    #[ORM\Column(name: 'mark', type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $mark = null;

    #[ORM\Column(name: 'is_closed', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isClosed = null;

    #[ORM\Column(name: 'is_free', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isFree = null;

    #[ORM\ManyToOne(targetEntity: ObservationMark::class)]
    #[ORM\JoinColumn(name: 'observation_mark_id', referencedColumnName: 'id', nullable: true)]
    private ?ObservationMark $observationMark = null;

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

    public function getCourseSubjectStudent(): ?CourseSubjectStudent
    {
        return $this->courseSubjectStudent;
    }

    public function setCourseSubjectStudent(?CourseSubjectStudent $courseSubjectStudent): static
    {
        $this->courseSubjectStudent = $courseSubjectStudent;

        return $this;
    }

    public function getMarkNumber(): int
    {
        return $this->markNumber;
    }

    public function setMarkNumber(int $markNumber): static
    {
        $this->markNumber = $markNumber;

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

    public function getIsClosed(): ?bool
    {
        return $this->isClosed;
    }

    public function setIsClosed(?bool $isClosed): static
    {
        $this->isClosed = $isClosed;

        return $this;
    }

    public function getIsFree(): ?bool
    {
        return $this->isFree;
    }

    public function setIsFree(?bool $isFree): static
    {
        $this->isFree = $isFree;

        return $this;
    }

    public function getObservationMark(): ?ObservationMark
    {
        return $this->observationMark;
    }

    public function setObservationMark(?ObservationMark $observationMark): static
    {
        $this->observationMark = $observationMark;

        return $this;
    }
}

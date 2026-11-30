<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_examination_repproved_subject')]
class StudentExaminationRepprovedSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: StudentRepprovedCourseSubject::class)]
    #[ORM\JoinColumn(name: 'student_repproved_course_subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?StudentRepprovedCourseSubject $studentRepprovedCourseSubject = null;

    #[ORM\ManyToOne(targetEntity: ExaminationRepprovedSubject::class)]
    #[ORM\JoinColumn(name: 'examination_repproved_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?ExaminationRepprovedSubject $examinationRepprovedSubject = null;

    #[ORM\Column(name: 'mark', type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $mark = null;

    #[ORM\Column(name: 'is_absent', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isAbsent = null;

    #[ORM\Column(name: 'date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(name: 'folio_number', type: Types::STRING, length: 20, nullable: true)]
    private ?string $folioNumber = null;

    #[ORM\Column(name: 'not_averageable_mark', type: Types::INTEGER, nullable: true)]
    private ?int $notAverageableMark = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getStudentRepprovedCourseSubject(): ?StudentRepprovedCourseSubject
    {
        return $this->studentRepprovedCourseSubject;
    }

    public function setStudentRepprovedCourseSubject(?StudentRepprovedCourseSubject $studentRepprovedCourseSubject): static
    {
        $this->studentRepprovedCourseSubject = $studentRepprovedCourseSubject;

        return $this;
    }

    public function getExaminationRepprovedSubject(): ?ExaminationRepprovedSubject
    {
        return $this->examinationRepprovedSubject;
    }

    public function setExaminationRepprovedSubject(?ExaminationRepprovedSubject $examinationRepprovedSubject): static
    {
        $this->examinationRepprovedSubject = $examinationRepprovedSubject;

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

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(?\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getFolioNumber(): ?string
    {
        return $this->folioNumber;
    }

    public function setFolioNumber(?string $folioNumber): static
    {
        $this->folioNumber = $folioNumber;

        return $this;
    }

    public function getNotAverageableMark(): ?int
    {
        return $this->notAverageableMark;
    }

    public function setNotAverageableMark(?int $notAverageableMark): static
    {
        $this->notAverageableMark = $notAverageableMark;

        return $this;
    }
}

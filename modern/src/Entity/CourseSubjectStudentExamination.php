<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'course_subject_student_examination')]
class CourseSubjectStudentExamination
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CourseSubjectStudent::class)]
    #[ORM\JoinColumn(name: 'course_subject_student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CourseSubjectStudent $courseSubjectStudent = null;

    #[ORM\ManyToOne(targetEntity: ExaminationSubject::class)]
    #[ORM\JoinColumn(name: 'examination_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?ExaminationSubject $examinationSubject = null;

    #[ORM\Column(name: 'mark', type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $mark = null;

    #[ORM\Column(name: 'is_absent', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isAbsent = null;

    #[ORM\Column(name: 'examination_number', type: Types::INTEGER, nullable: false, options: ['default' => 1])]
    private ?int $examinationNumber = null;

    #[ORM\Column(name: 'can_take_examination', type: Types::BOOLEAN, nullable: true, options: ['default' => true])]
    private ?bool $canTakeExamination = null;

    #[ORM\Column(name: 'date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(name: 'folio_number', type: Types::STRING, length: 20, nullable: true)]
    private ?string $folioNumber = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getExaminationSubject(): ?ExaminationSubject
    {
        return $this->examinationSubject;
    }

    public function setExaminationSubject(?ExaminationSubject $examinationSubject): static
    {
        $this->examinationSubject = $examinationSubject;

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

    public function getExaminationNumber(): ?int
    {
        return $this->examinationNumber;
    }

    public function setExaminationNumber(?int $examinationNumber): static
    {
        $this->examinationNumber = $examinationNumber;

        return $this;
    }

    public function getCanTakeExamination(): ?bool
    {
        return $this->canTakeExamination;
    }

    public function setCanTakeExamination(?bool $canTakeExamination): static
    {
        $this->canTakeExamination = $canTakeExamination;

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
}

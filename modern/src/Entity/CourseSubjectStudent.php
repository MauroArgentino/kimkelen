<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'course_subject_student')]
class CourseSubjectStudent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: CourseSubject::class)]
    #[ORM\JoinColumn(name: 'course_subject_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CourseSubject $courseSubject = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\ManyToOne(targetEntity: StudentApprovedCourseSubject::class)]
    #[ORM\JoinColumn(name: 'student_approved_course_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    private ?StudentApprovedCourseSubject $studentApprovedCourseSubject = null;

    #[ORM\Column(name: 'is_not_averageable', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $isNotAverageable = null;

    #[ORM\Column(name: 'observation_final', type: Types::INTEGER, nullable: true, options: ['default' => null])]
    private ?int $observationFinal = null;

    #[ORM\Column(name: 'not_averageable_calification', type: Types::INTEGER, nullable: true, options: ['default' => null])]
    private ?int $notAverageableCalification = null;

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

    public function getCourseSubject(): ?CourseSubject
    {
        return $this->courseSubject;
    }

    public function setCourseSubject(?CourseSubject $courseSubject): static
    {
        $this->courseSubject = $courseSubject;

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

    public function getStudentApprovedCourseSubject(): ?StudentApprovedCourseSubject
    {
        return $this->studentApprovedCourseSubject;
    }

    public function setStudentApprovedCourseSubject(?StudentApprovedCourseSubject $studentApprovedCourseSubject): static
    {
        $this->studentApprovedCourseSubject = $studentApprovedCourseSubject;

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

    public function getObservationFinal(): ?int
    {
        return $this->observationFinal;
    }

    public function setObservationFinal(?int $observationFinal): static
    {
        $this->observationFinal = $observationFinal;

        return $this;
    }

    public function getNotAverageableCalification(): ?int
    {
        return $this->notAverageableCalification;
    }

    public function setNotAverageableCalification(?int $notAverageableCalification): static
    {
        $this->notAverageableCalification = $notAverageableCalification;

        return $this;
    }
}

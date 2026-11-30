<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'course_subject_student_pathway')]
class CourseSubjectStudentPathway
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false)]
    private ?Student $student = null;

    #[ORM\ManyToOne(targetEntity: CourseSubject::class)]
    #[ORM\JoinColumn(name: 'course_subject_id', referencedColumnName: 'id', nullable: false)]
    private ?CourseSubject $courseSubject = null;

    #[ORM\Column(name: 'mark', type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $mark = null;

    #[ORM\Column(name: 'approval_date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $approvalDate = null;

    #[ORM\ManyToOne(targetEntity: PathwayStudent::class)]
    #[ORM\JoinColumn(name: 'pathway_student_id', referencedColumnName: 'id', nullable: false)]
    private ?PathwayStudent $pathwayStudent = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getCourseSubject(): ?CourseSubject
    {
        return $this->courseSubject;
    }

    public function setCourseSubject(?CourseSubject $courseSubject): static
    {
        $this->courseSubject = $courseSubject;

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

    public function getApprovalDate(): ?\DateTimeImmutable
    {
        return $this->approvalDate;
    }

    public function setApprovalDate(?\DateTimeImmutable $approvalDate): static
    {
        $this->approvalDate = $approvalDate;

        return $this;
    }

    public function getPathwayStudent(): ?PathwayStudent
    {
        return $this->pathwayStudent;
    }

    public function setPathwayStudent(?PathwayStudent $pathwayStudent): static
    {
        $this->pathwayStudent = $pathwayStudent;

        return $this;
    }
}

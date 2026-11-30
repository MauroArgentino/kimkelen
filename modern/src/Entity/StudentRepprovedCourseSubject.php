<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_repproved_course_subject')]
class StudentRepprovedCourseSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(targetEntity: CourseSubjectStudent::class)]
    #[ORM\JoinColumn(name: 'course_subject_student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CourseSubjectStudent $courseSubjectStudent = null;

    #[ORM\ManyToOne(targetEntity: StudentApprovedCareerSubject::class)]
    #[ORM\JoinColumn(name: 'student_approved_career_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?StudentApprovedCareerSubject $studentApprovedCareerSubject = null;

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

    public function getCourseSubjectStudent(): ?CourseSubjectStudent
    {
        return $this->courseSubjectStudent;
    }

    public function setCourseSubjectStudent(?CourseSubjectStudent $courseSubjectStudent): static
    {
        $this->courseSubjectStudent = $courseSubjectStudent;

        return $this;
    }

    public function getStudentApprovedCareerSubject(): ?StudentApprovedCareerSubject
    {
        return $this->studentApprovedCareerSubject;
    }

    public function setStudentApprovedCareerSubject(?StudentApprovedCareerSubject $studentApprovedCareerSubject): static
    {
        $this->studentApprovedCareerSubject = $studentApprovedCareerSubject;

        return $this;
    }
}

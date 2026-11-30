<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_disapproved_course_subject')]
class StudentDisapprovedCourseSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CourseSubjectStudent::class)]
    #[ORM\JoinColumn(name: 'course_subject_student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CourseSubjectStudent $courseSubjectStudent = null;

    #[ORM\Column(name: 'examination_number', type: Types::INTEGER, nullable: true, options: ['default' => 0])]
    private ?int $examinationNumber = null;

    #[ORM\ManyToOne(targetEntity: StudentApprovedCareerSubject::class)]
    #[ORM\JoinColumn(name: 'student_approved_career_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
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

    public function getCourseSubjectStudent(): ?CourseSubjectStudent
    {
        return $this->courseSubjectStudent;
    }

    public function setCourseSubjectStudent(?CourseSubjectStudent $courseSubjectStudent): static
    {
        $this->courseSubjectStudent = $courseSubjectStudent;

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

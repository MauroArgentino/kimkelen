<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_attendance')]
class StudentAttendance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CareerSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CareerSchoolYear $careerSchoolYear = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\Column(name: 'day', type: Types::DATE_IMMUTABLE, nullable: false)]
    private \DateTimeImmutable $day;

    #[ORM\ManyToOne(targetEntity: AbsenceType::class)]
    #[ORM\JoinColumn(name: 'absence_type_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?AbsenceType $absenceType = null;

    #[ORM\Column(name: 'value', type: Types::DECIMAL, precision: 3, scale: 2, nullable: true, options: ['default' => '0.00'])]
    private ?string $value = null;

    #[ORM\ManyToOne(targetEntity: CourseSubject::class)]
    #[ORM\JoinColumn(name: 'course_subject_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?CourseSubject $courseSubject = null;

    #[ORM\ManyToOne(targetEntity: StudentAttendanceJustification::class)]
    #[ORM\JoinColumn(name: 'student_attendance_justification_id', referencedColumnName: 'id', nullable: true)]
    private ?StudentAttendanceJustification $studentAttendanceJustification = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getCareerSchoolYear(): ?CareerSchoolYear
    {
        return $this->careerSchoolYear;
    }

    public function setCareerSchoolYear(?CareerSchoolYear $careerSchoolYear): static
    {
        $this->careerSchoolYear = $careerSchoolYear;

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

    public function getDay(): \DateTimeImmutable
    {
        return $this->day;
    }

    public function setDay(\DateTimeImmutable $day): static
    {
        $this->day = $day;

        return $this;
    }

    public function getAbsenceType(): ?AbsenceType
    {
        return $this->absenceType;
    }

    public function setAbsenceType(?AbsenceType $absenceType): static
    {
        $this->absenceType = $absenceType;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): static
    {
        $this->value = $value;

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

    public function getStudentAttendanceJustification(): ?StudentAttendanceJustification
    {
        return $this->studentAttendanceJustification;
    }

    public function setStudentAttendanceJustification(?StudentAttendanceJustification $studentAttendanceJustification): static
    {
        $this->studentAttendanceJustification = $studentAttendanceJustification;

        return $this;
    }
}

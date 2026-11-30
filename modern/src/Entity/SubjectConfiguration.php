<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'subject_configuration')]
class SubjectConfiguration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'course_marks', type: Types::INTEGER, nullable: false, options: ['default' => 3])]
    private ?int $courseMarks = null;

    #[ORM\Column(name: 'final_examination_required', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $finalExaminationRequired = null;

    #[ORM\Column(name: 'course_required', type: Types::BOOLEAN, nullable: true, options: ['default' => true])]
    private ?bool $courseRequired = null;

    #[ORM\Column(name: 'course_minimun_mark', type: Types::INTEGER, nullable: true, options: ['default' => 7])]
    private ?int $courseMinimunMark = null;

    #[ORM\Column(name: 'course_examination_count', type: Types::INTEGER, nullable: false, options: ['default' => 2])]
    private ?int $courseExaminationCount = null;

    #[ORM\Column(name: 'max_previous', type: Types::INTEGER, nullable: false, options: ['default' => 1])]
    private ?int $maxPrevious = null;

    #[ORM\Column(name: 'evaluation_method', type: Types::INTEGER, nullable: true, options: ['default' => 1])]
    private ?int $evaluationMethod = null;

    #[ORM\Column(name: 'course_type', type: Types::INTEGER, nullable: true, options: ['default' => 1])]
    private ?int $courseType = null;

    #[ORM\Column(name: 'attendance_type', type: Types::INTEGER, nullable: false, options: ['default' => 1])]
    private ?int $attendanceType = null;

    #[ORM\Column(name: 'max_disciplinary_sanctions', type: Types::INTEGER, nullable: true, options: ['default' => 0])]
    private ?int $maxDisciplinarySanctions = null;

    #[ORM\Column(name: 'when_disapprove_show_string', type: Types::BOOLEAN, nullable: true, options: ['default' => 0])]
    private ?bool $whenDisapproveShowString = null;

    #[ORM\Column(name: 'necessary_student_approved_career_subject_to_show_prom_def', type: Types::BOOLEAN, nullable: true, options: ['default' => 1])]
    private ?bool $necessaryStudentApprovedCareerSubjectToShowPromDef = null;

    #[ORM\Column(name: 'numerical_mark', type: Types::INTEGER, nullable: true, options: ['default' => 1])]
    private ?int $numericalMark = null;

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

    public function getCourseMarks(): ?int
    {
        return $this->courseMarks;
    }

    public function setCourseMarks(?int $courseMarks): static
    {
        $this->courseMarks = $courseMarks;

        return $this;
    }

    public function getFinalExaminationRequired(): ?bool
    {
        return $this->finalExaminationRequired;
    }

    public function setFinalExaminationRequired(?bool $finalExaminationRequired): static
    {
        $this->finalExaminationRequired = $finalExaminationRequired;

        return $this;
    }

    public function getCourseRequired(): ?bool
    {
        return $this->courseRequired;
    }

    public function setCourseRequired(?bool $courseRequired): static
    {
        $this->courseRequired = $courseRequired;

        return $this;
    }

    public function getCourseMinimunMark(): ?int
    {
        return $this->courseMinimunMark;
    }

    public function setCourseMinimunMark(?int $courseMinimunMark): static
    {
        $this->courseMinimunMark = $courseMinimunMark;

        return $this;
    }

    public function getCourseExaminationCount(): ?int
    {
        return $this->courseExaminationCount;
    }

    public function setCourseExaminationCount(?int $courseExaminationCount): static
    {
        $this->courseExaminationCount = $courseExaminationCount;

        return $this;
    }

    public function getMaxPrevious(): ?int
    {
        return $this->maxPrevious;
    }

    public function setMaxPrevious(?int $maxPrevious): static
    {
        $this->maxPrevious = $maxPrevious;

        return $this;
    }

    public function getEvaluationMethod(): ?int
    {
        return $this->evaluationMethod;
    }

    public function setEvaluationMethod(?int $evaluationMethod): static
    {
        $this->evaluationMethod = $evaluationMethod;

        return $this;
    }

    public function getCourseType(): ?int
    {
        return $this->courseType;
    }

    public function setCourseType(?int $courseType): static
    {
        $this->courseType = $courseType;

        return $this;
    }

    public function getAttendanceType(): ?int
    {
        return $this->attendanceType;
    }

    public function setAttendanceType(?int $attendanceType): static
    {
        $this->attendanceType = $attendanceType;

        return $this;
    }

    public function getMaxDisciplinarySanctions(): ?int
    {
        return $this->maxDisciplinarySanctions;
    }

    public function setMaxDisciplinarySanctions(?int $maxDisciplinarySanctions): static
    {
        $this->maxDisciplinarySanctions = $maxDisciplinarySanctions;

        return $this;
    }

    public function getWhenDisapproveShowString(): ?bool
    {
        return $this->whenDisapproveShowString;
    }

    public function setWhenDisapproveShowString(?bool $whenDisapproveShowString): static
    {
        $this->whenDisapproveShowString = $whenDisapproveShowString;

        return $this;
    }

    public function getNecessaryStudentApprovedCareerSubjectToShowPromDef(): ?bool
    {
        return $this->necessaryStudentApprovedCareerSubjectToShowPromDef;
    }

    public function setNecessaryStudentApprovedCareerSubjectToShowPromDef(?bool $necessaryStudentApprovedCareerSubjectToShowPromDef): static
    {
        $this->necessaryStudentApprovedCareerSubjectToShowPromDef = $necessaryStudentApprovedCareerSubjectToShowPromDef;

        return $this;
    }

    public function getNumericalMark(): ?int
    {
        return $this->numericalMark;
    }

    public function setNumericalMark(?int $numericalMark): static
    {
        $this->numericalMark = $numericalMark;

        return $this;
    }
}

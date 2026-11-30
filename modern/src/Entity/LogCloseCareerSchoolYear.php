<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'log_close_career_school_year')]
class LogCloseCareerSchoolYear
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: CourseSubjectStudent::class)]
    #[ORM\JoinColumn(name: 'course_subject_student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?CourseSubjectStudent $courseSubjectStudent = null;

    #[ORM\Column(name: 'course_result', type: Types::STRING, length: 50, nullable: false)]
    private string $courseResult;

    #[ORM\Column(name: 'course_result_id', type: Types::INTEGER, nullable: false)]
    private int $courseResultId;

    #[ORM\Column(name: 'username', type: Types::STRING, length: 50, nullable: false)]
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

    public function getCourseSubjectStudent(): ?CourseSubjectStudent
    {
        return $this->courseSubjectStudent;
    }

    public function setCourseSubjectStudent(?CourseSubjectStudent $courseSubjectStudent): static
    {
        $this->courseSubjectStudent = $courseSubjectStudent;

        return $this;
    }

    public function getCourseResult(): string
    {
        return $this->courseResult;
    }

    public function setCourseResult(string $courseResult): static
    {
        $this->courseResult = $courseResult;

        return $this;
    }

    public function getCourseResultId(): int
    {
        return $this->courseResultId;
    }

    public function setCourseResultId(int $courseResultId): static
    {
        $this->courseResultId = $courseResultId;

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

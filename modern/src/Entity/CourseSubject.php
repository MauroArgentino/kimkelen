<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'course_subject')]
class CourseSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Course::class)]
    #[ORM\JoinColumn(name: 'course_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Course $course = null;

    #[ORM\ManyToOne(targetEntity: CareerSubjectSchoolYear::class)]
    #[ORM\JoinColumn(name: 'career_subject_school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?CareerSubjectSchoolYear $careerSubjectSchoolYear = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getCourse(): ?Course
    {
        return $this->course;
    }

    public function setCourse(?Course $course): static
    {
        $this->course = $course;

        return $this;
    }

    public function getCareerSubjectSchoolYear(): ?CareerSubjectSchoolYear
    {
        return $this->careerSubjectSchoolYear;
    }

    public function setCareerSubjectSchoolYear(?CareerSubjectSchoolYear $careerSubjectSchoolYear): static
    {
        $this->careerSubjectSchoolYear = $careerSubjectSchoolYear;

        return $this;
    }
}

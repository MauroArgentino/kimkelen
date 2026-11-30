<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'career_student')]
class CareerStudent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: Career::class)]
    #[ORM\JoinColumn(name: 'career_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Career $career = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Student $student = null;

    #[ORM\ManyToOne(targetEntity: Orientation::class)]
    #[ORM\JoinColumn(name: 'orientation_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Orientation $orientation = null;

    #[ORM\ManyToOne(targetEntity: SubOrientation::class)]
    #[ORM\JoinColumn(name: 'sub_orientation_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?SubOrientation $subOrientation = null;

    #[ORM\Column(name: 'orientation_change_observations', type: Types::TEXT, nullable: true)]
    private ?string $orientationChangeObservations = null;

    #[ORM\Column(name: 'start_year', type: Types::INTEGER, nullable: true, options: ['default' => 1])]
    private ?int $startYear = null;

    #[ORM\Column(name: 'file_number', type: Types::STRING, length: 20, nullable: false)]
    private string $fileNumber;

    #[ORM\Column(name: 'status', type: Types::INTEGER, nullable: true, options: ['default' => 0])]
    private ?int $status = null;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'graduation_school_year_id', referencedColumnName: 'id', nullable: true)]
    private ?SchoolYear $graduationSchoolYear = null;

    #[ORM\Column(name: 'admission_date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $admissionDate = null;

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

    public function getCareer(): ?Career
    {
        return $this->career;
    }

    public function setCareer(?Career $career): static
    {
        $this->career = $career;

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

    public function getOrientation(): ?Orientation
    {
        return $this->orientation;
    }

    public function setOrientation(?Orientation $orientation): static
    {
        $this->orientation = $orientation;

        return $this;
    }

    public function getSubOrientation(): ?SubOrientation
    {
        return $this->subOrientation;
    }

    public function setSubOrientation(?SubOrientation $subOrientation): static
    {
        $this->subOrientation = $subOrientation;

        return $this;
    }

    public function getOrientationChangeObservations(): ?string
    {
        return $this->orientationChangeObservations;
    }

    public function setOrientationChangeObservations(?string $orientationChangeObservations): static
    {
        $this->orientationChangeObservations = $orientationChangeObservations;

        return $this;
    }

    public function getStartYear(): ?int
    {
        return $this->startYear;
    }

    public function setStartYear(?int $startYear): static
    {
        $this->startYear = $startYear;

        return $this;
    }

    public function getFileNumber(): string
    {
        return $this->fileNumber;
    }

    public function setFileNumber(string $fileNumber): static
    {
        $this->fileNumber = $fileNumber;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getGraduationSchoolYear(): ?SchoolYear
    {
        return $this->graduationSchoolYear;
    }

    public function setGraduationSchoolYear(?SchoolYear $graduationSchoolYear): static
    {
        $this->graduationSchoolYear = $graduationSchoolYear;

        return $this;
    }

    public function getAdmissionDate(): ?\DateTimeImmutable
    {
        return $this->admissionDate;
    }

    public function setAdmissionDate(?\DateTimeImmutable $admissionDate): static
    {
        $this->admissionDate = $admissionDate;

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student_advice')]
class StudentDisciplinarySanction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'number', type: Types::STRING, length: 11, nullable: true)]
    private ?string $number = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 255, nullable: true)]
    private ?string $name = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?Student $student = null;

    #[ORM\Column(name: 'request_date', type: Types::DATE_IMMUTABLE, nullable: false)]
    private \DateTimeImmutable $requestDate;

    #[ORM\Column(name: 'resolution_date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $resolutionDate = null;

    #[ORM\Column(name: 'value', type: Types::DECIMAL, precision: 10, scale: 2, nullable: true, options: ['default' => '1.00'])]
    private ?string $value = null;

    #[ORM\ManyToOne(targetEntity: DisciplinarySanctionType::class)]
    #[ORM\JoinColumn(name: 'disciplinary_sanction_type_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?DisciplinarySanctionType $disciplinarySanctionType = null;

    #[ORM\ManyToOne(targetEntity: SanctionType::class)]
    #[ORM\JoinColumn(name: 'sanction_type_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SanctionType $sanctionType = null;

    #[ORM\Column(name: 'observation', type: Types::TEXT, nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(name: 'document', type: Types::STRING, length: 255, nullable: true)]
    private ?string $document = null;

    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(name: 'applicant_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Person $applicant = null;

    #[ORM\Column(name: 'applicant_other', type: Types::STRING, length: 255, nullable: true)]
    private ?string $applicantOther = null;

    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(name: 'responsible_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    private ?Person $responsible = null;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'school_year_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private ?SchoolYear $schoolYear = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): static
    {
        $this->number = $number;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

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

    public function getRequestDate(): \DateTimeImmutable
    {
        return $this->requestDate;
    }

    public function setRequestDate(\DateTimeImmutable $requestDate): static
    {
        $this->requestDate = $requestDate;

        return $this;
    }

    public function getResolutionDate(): ?\DateTimeImmutable
    {
        return $this->resolutionDate;
    }

    public function setResolutionDate(?\DateTimeImmutable $resolutionDate): static
    {
        $this->resolutionDate = $resolutionDate;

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

    public function getDisciplinarySanctionType(): ?DisciplinarySanctionType
    {
        return $this->disciplinarySanctionType;
    }

    public function setDisciplinarySanctionType(?DisciplinarySanctionType $disciplinarySanctionType): static
    {
        $this->disciplinarySanctionType = $disciplinarySanctionType;

        return $this;
    }

    public function getSanctionType(): ?SanctionType
    {
        return $this->sanctionType;
    }

    public function setSanctionType(?SanctionType $sanctionType): static
    {
        $this->sanctionType = $sanctionType;

        return $this;
    }

    public function getObservation(): ?string
    {
        return $this->observation;
    }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;

        return $this;
    }

    public function getDocument(): ?string
    {
        return $this->document;
    }

    public function setDocument(?string $document): static
    {
        $this->document = $document;

        return $this;
    }

    public function getApplicant(): ?Person
    {
        return $this->applicant;
    }

    public function setApplicant(?Person $applicant): static
    {
        $this->applicant = $applicant;

        return $this;
    }

    public function getApplicantOther(): ?string
    {
        return $this->applicantOther;
    }

    public function setApplicantOther(?string $applicantOther): static
    {
        $this->applicantOther = $applicantOther;

        return $this;
    }

    public function getResponsible(): ?Person
    {
        return $this->responsible;
    }

    public function setResponsible(?Person $responsible): static
    {
        $this->responsible = $responsible;

        return $this;
    }

    public function getSchoolYear(): ?SchoolYear
    {
        return $this->schoolYear;
    }

    public function setSchoolYear(?SchoolYear $schoolYear): static
    {
        $this->schoolYear = $schoolYear;

        return $this;
    }
}

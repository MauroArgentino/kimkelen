<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'log_medical_certificate')]
class LogMedicalCertificate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(targetEntity: MedicalCertificate::class)]
    #[ORM\JoinColumn(name: 'medical_certificate_id', referencedColumnName: 'id', nullable: true)]
    private ?MedicalCertificate $medicalCertificate = null;

    #[ORM\Column(name: 'username', type: Types::STRING, length: 255, nullable: true)]
    private ?string $username = null;

    #[ORM\Column(name: 'description', type: Types::STRING, length: 255, nullable: false)]
    private string $description;

    #[ORM\Column(name: 'certificate', type: Types::STRING, length: 255, nullable: false)]
    private string $certificate;

    #[ORM\ManyToOne(targetEntity: SchoolYear::class)]
    #[ORM\JoinColumn(name: 'school_year_id', referencedColumnName: 'id', nullable: true)]
    private ?SchoolYear $schoolYear = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(name: 'student_id', referencedColumnName: 'id', nullable: true)]
    private ?Student $student = null;

    #[ORM\Column(name: 'certificate_status_id', type: Types::INTEGER, nullable: false)]
    private int $certificateStatusId;

    #[ORM\Column(name: 'date', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(name: 'theoric_class', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $theoricClass = null;

    #[ORM\Column(name: 'theoric_class_from', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $theoricClassFrom = null;

    #[ORM\Column(name: 'theoric_class_to', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $theoricClassTo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getMedicalCertificate(): ?MedicalCertificate
    {
        return $this->medicalCertificate;
    }

    public function setMedicalCertificate(?MedicalCertificate $medicalCertificate): static
    {
        $this->medicalCertificate = $medicalCertificate;

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCertificate(): string
    {
        return $this->certificate;
    }

    public function setCertificate(string $certificate): static
    {
        $this->certificate = $certificate;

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

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

        return $this;
    }

    public function getCertificateStatusId(): int
    {
        return $this->certificateStatusId;
    }

    public function setCertificateStatusId(int $certificateStatusId): static
    {
        $this->certificateStatusId = $certificateStatusId;

        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(?\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getTheoricClass(): ?bool
    {
        return $this->theoricClass;
    }

    public function setTheoricClass(?bool $theoricClass): static
    {
        $this->theoricClass = $theoricClass;

        return $this;
    }

    public function getTheoricClassFrom(): ?\DateTimeImmutable
    {
        return $this->theoricClassFrom;
    }

    public function setTheoricClassFrom(?\DateTimeImmutable $theoricClassFrom): static
    {
        $this->theoricClassFrom = $theoricClassFrom;

        return $this;
    }

    public function getTheoricClassTo(): ?\DateTimeImmutable
    {
        return $this->theoricClassTo;
    }

    public function setTheoricClassTo(?\DateTimeImmutable $theoricClassTo): static
    {
        $this->theoricClassTo = $theoricClassTo;

        return $this;
    }
}

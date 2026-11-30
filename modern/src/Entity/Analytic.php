<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'analytic')]
class Analytic
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'description', type: Types::STRING, length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(targetEntity: CareerStudent::class)]
    #[ORM\JoinColumn(name: 'career_student_id', referencedColumnName: 'id', nullable: false)]
    private ?CareerStudent $careerStudent = null;

    #[ORM\Column(name: 'certificate', type: Types::BLOB, nullable: true)]
    private ?string $certificate = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'certificate_number', type: Types::STRING, length: 20, nullable: true)]
    private ?string $certificateNumber = null;

    #[ORM\Column(name: 'observations', type: Types::STRING, length: 100, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column(name: 'previous_certificate', type: Types::STRING, length: 255, nullable: true)]
    private ?string $previousCertificate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCareerStudent(): ?CareerStudent
    {
        return $this->careerStudent;
    }

    public function setCareerStudent(?CareerStudent $careerStudent): static
    {
        $this->careerStudent = $careerStudent;

        return $this;
    }

    public function getCertificate(): ?string
    {
        return $this->certificate;
    }

    public function setCertificate(?string $certificate): static
    {
        $this->certificate = $certificate;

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

    public function getCertificateNumber(): ?string
    {
        return $this->certificateNumber;
    }

    public function setCertificateNumber(?string $certificateNumber): static
    {
        $this->certificateNumber = $certificateNumber;

        return $this;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): static
    {
        $this->observations = $observations;

        return $this;
    }

    public function getPreviousCertificate(): ?string
    {
        return $this->previousCertificate;
    }

    public function setPreviousCertificate(?string $previousCertificate): static
    {
        $this->previousCertificate = $previousCertificate;

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'student')]
class Student
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'global_file_number', type: Types::STRING, length: 20, nullable: false)]
    private string $globalFileNumber;

    #[ORM\Column(name: 'order_of_merit', type: Types::STRING, length: 20, nullable: true)]
    private ?string $orderOfMerit = null;

    #[ORM\Column(name: 'folio_number', type: Types::STRING, length: 20, nullable: true)]
    private ?string $folioNumber = null;

    #[ORM\ManyToOne(targetEntity: Person::class)]
    #[ORM\JoinColumn(name: 'person_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?Person $person = null;

    #[ORM\ManyToOne(targetEntity: Occupation::class)]
    #[ORM\JoinColumn(name: 'occupation_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Occupation $occupation = null;

    #[ORM\Column(name: 'busy_starts_at', type: Types::TIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $busyStartsAt = null;

    #[ORM\Column(name: 'busy_ends_at', type: Types::TIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $busyEndsAt = null;

    #[ORM\Column(name: 'blood_group', type: Types::STRING, length: 50, nullable: true)]
    private ?string $bloodGroup = null;

    #[ORM\Column(name: 'blood_factor', type: Types::STRING, length: 50, nullable: true)]
    private ?string $bloodFactor = null;

    #[ORM\Column(name: 'emergency_information', type: Types::TEXT, nullable: true)]
    private ?string $emergencyInformation = null;

    #[ORM\ManyToOne(targetEntity: HealthCoverage::class)]
    #[ORM\JoinColumn(name: 'health_coverage_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?HealthCoverage $healthCoverage = null;

    #[ORM\ManyToOne(targetEntity: OriginSchool::class)]
    #[ORM\JoinColumn(name: 'origin_school_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?OriginSchool $originSchool = null;

    #[ORM\Column(name: 'educational_dependency', type: Types::STRING, length: 255, nullable: true)]
    private ?string $educationalDependency = null;

    #[ORM\Column(name: 'judicial_restriction', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $judicialRestriction = null;

    #[ORM\Column(name: 'photos_authorization', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $photosAuthorization = null;

    #[ORM\Column(name: 'withdrawal_authorization', type: Types::BOOLEAN, nullable: true, options: ['default' => false])]
    private ?bool $withdrawalAuthorization = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getGlobalFileNumber(): string
    {
        return $this->globalFileNumber;
    }

    public function setGlobalFileNumber(string $globalFileNumber): static
    {
        $this->globalFileNumber = $globalFileNumber;

        return $this;
    }

    public function getOrderOfMerit(): ?string
    {
        return $this->orderOfMerit;
    }

    public function setOrderOfMerit(?string $orderOfMerit): static
    {
        $this->orderOfMerit = $orderOfMerit;

        return $this;
    }

    public function getFolioNumber(): ?string
    {
        return $this->folioNumber;
    }

    public function setFolioNumber(?string $folioNumber): static
    {
        $this->folioNumber = $folioNumber;

        return $this;
    }

    public function getPerson(): ?Person
    {
        return $this->person;
    }

    public function setPerson(?Person $person): static
    {
        $this->person = $person;

        return $this;
    }

    public function getOccupation(): ?Occupation
    {
        return $this->occupation;
    }

    public function setOccupation(?Occupation $occupation): static
    {
        $this->occupation = $occupation;

        return $this;
    }

    public function getBusyStartsAt(): ?\DateTimeImmutable
    {
        return $this->busyStartsAt;
    }

    public function setBusyStartsAt(?\DateTimeImmutable $busyStartsAt): static
    {
        $this->busyStartsAt = $busyStartsAt;

        return $this;
    }

    public function getBusyEndsAt(): ?\DateTimeImmutable
    {
        return $this->busyEndsAt;
    }

    public function setBusyEndsAt(?\DateTimeImmutable $busyEndsAt): static
    {
        $this->busyEndsAt = $busyEndsAt;

        return $this;
    }

    public function getBloodGroup(): ?string
    {
        return $this->bloodGroup;
    }

    public function setBloodGroup(?string $bloodGroup): static
    {
        $this->bloodGroup = $bloodGroup;

        return $this;
    }

    public function getBloodFactor(): ?string
    {
        return $this->bloodFactor;
    }

    public function setBloodFactor(?string $bloodFactor): static
    {
        $this->bloodFactor = $bloodFactor;

        return $this;
    }

    public function getEmergencyInformation(): ?string
    {
        return $this->emergencyInformation;
    }

    public function setEmergencyInformation(?string $emergencyInformation): static
    {
        $this->emergencyInformation = $emergencyInformation;

        return $this;
    }

    public function getHealthCoverage(): ?HealthCoverage
    {
        return $this->healthCoverage;
    }

    public function setHealthCoverage(?HealthCoverage $healthCoverage): static
    {
        $this->healthCoverage = $healthCoverage;

        return $this;
    }

    public function getOriginSchool(): ?OriginSchool
    {
        return $this->originSchool;
    }

    public function setOriginSchool(?OriginSchool $originSchool): static
    {
        $this->originSchool = $originSchool;

        return $this;
    }

    public function getEducationalDependency(): ?string
    {
        return $this->educationalDependency;
    }

    public function setEducationalDependency(?string $educationalDependency): static
    {
        $this->educationalDependency = $educationalDependency;

        return $this;
    }

    public function getJudicialRestriction(): ?bool
    {
        return $this->judicialRestriction;
    }

    public function setJudicialRestriction(?bool $judicialRestriction): static
    {
        $this->judicialRestriction = $judicialRestriction;

        return $this;
    }

    public function getPhotosAuthorization(): ?bool
    {
        return $this->photosAuthorization;
    }

    public function setPhotosAuthorization(?bool $photosAuthorization): static
    {
        $this->photosAuthorization = $photosAuthorization;

        return $this;
    }

    public function getWithdrawalAuthorization(): ?bool
    {
        return $this->withdrawalAuthorization;
    }

    public function setWithdrawalAuthorization(?bool $withdrawalAuthorization): static
    {
        $this->withdrawalAuthorization = $withdrawalAuthorization;

        return $this;
    }
}

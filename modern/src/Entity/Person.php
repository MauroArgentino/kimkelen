<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity]
#[ORM\Table(name: 'person')]
class Person
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'lastname', type: Types::STRING, length: 255, nullable: false)]
    private string $lastname;

    #[ORM\Column(name: 'firstname', type: Types::STRING, length: 255, nullable: false)]
    private string $firstname;

    #[ORM\Column(name: 'identification_type', type: Types::INTEGER, nullable: true)]
    private ?int $identificationType = null;

    #[ORM\Column(name: 'identification_number', type: Types::STRING, length: 20, nullable: true)]
    private ?string $identificationNumber = null;

    #[ORM\Column(name: 'sex', type: Types::INTEGER, nullable: false)]
    private int $sex;

    #[ORM\Column(name: 'cuil', type: Types::STRING, length: 20, nullable: true)]
    private ?string $cuil = null;

    #[ORM\Column(name: 'is_active', type: Types::BOOLEAN, nullable: true, options: ['default' => true])]
    private ?bool $isActive = null;

    #[ORM\Column(name: 'email', type: Types::STRING, length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'phone', type: Types::STRING, length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(name: 'alternative_phone', type: Types::STRING, length: 255, nullable: true)]
    private ?string $alternativePhone = null;

    #[ORM\Column(name: 'birthdate', type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $birthdate = null;

    #[ORM\ManyToOne(targetEntity: Country::class)]
    #[ORM\JoinColumn(name: 'birth_country', referencedColumnName: 'id', nullable: true)]
    private ?Country $birthCountry = null;

    #[ORM\ManyToOne(targetEntity: State::class)]
    #[ORM\JoinColumn(name: 'birth_state', referencedColumnName: 'id', nullable: true)]
    private ?State $birthState = null;

    #[ORM\ManyToOne(targetEntity: Department::class)]
    #[ORM\JoinColumn(name: 'birth_department', referencedColumnName: 'id', nullable: true)]
    private ?Department $birthDepartment = null;

    #[ORM\ManyToOne(targetEntity: City::class)]
    #[ORM\JoinColumn(name: 'birth_city', referencedColumnName: 'id', nullable: true)]
    private ?City $birthCity = null;

    #[ORM\Column(name: 'observations', type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\ManyToOne(targetEntity: Address::class)]
    #[ORM\JoinColumn(name: 'address_id', referencedColumnName: 'id', nullable: true, onDelete: 'RESTRICT')]
    private ?Address $address = null;

    #[ORM\ManyToOne(targetEntity: SfGuardUser::class)]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    private ?SfGuardUser $user = null;

    #[ORM\Column(name: 'photo', type: Types::STRING, length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(name: 'nationality_id', type: Types::INTEGER, nullable: true)]
    private ?int $nationalityId = null;

    #[ORM\Column(name: 'nationality_other_id', type: Types::INTEGER, nullable: true)]
    private ?int $nationalityOtherId = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getIdentificationType(): ?int
    {
        return $this->identificationType;
    }

    public function setIdentificationType(?int $identificationType): static
    {
        $this->identificationType = $identificationType;

        return $this;
    }

    public function getIdentificationNumber(): ?string
    {
        return $this->identificationNumber;
    }

    public function setIdentificationNumber(?string $identificationNumber): static
    {
        $this->identificationNumber = $identificationNumber;

        return $this;
    }

    public function getSex(): int
    {
        return $this->sex;
    }

    public function setSex(int $sex): static
    {
        $this->sex = $sex;

        return $this;
    }

    public function getCuil(): ?string
    {
        return $this->cuil;
    }

    public function setCuil(?string $cuil): static
    {
        $this->cuil = $cuil;

        return $this;
    }

    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(?bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getAlternativePhone(): ?string
    {
        return $this->alternativePhone;
    }

    public function setAlternativePhone(?string $alternativePhone): static
    {
        $this->alternativePhone = $alternativePhone;

        return $this;
    }

    public function getBirthdate(): ?\DateTimeImmutable
    {
        return $this->birthdate;
    }

    public function setBirthdate(?\DateTimeImmutable $birthdate): static
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    public function getBirthCountry(): ?Country
    {
        return $this->birthCountry;
    }

    public function setBirthCountry(?Country $birthCountry): static
    {
        $this->birthCountry = $birthCountry;

        return $this;
    }

    public function getBirthState(): ?State
    {
        return $this->birthState;
    }

    public function setBirthState(?State $birthState): static
    {
        $this->birthState = $birthState;

        return $this;
    }

    public function getBirthDepartment(): ?Department
    {
        return $this->birthDepartment;
    }

    public function setBirthDepartment(?Department $birthDepartment): static
    {
        $this->birthDepartment = $birthDepartment;

        return $this;
    }

    public function getBirthCity(): ?City
    {
        return $this->birthCity;
    }

    public function setBirthCity(?City $birthCity): static
    {
        $this->birthCity = $birthCity;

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

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getUser(): ?SfGuardUser
    {
        return $this->user;
    }

    public function setUser(?SfGuardUser $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function getNationalityId(): ?int
    {
        return $this->nationalityId;
    }

    public function setNationalityId(?int $nationalityId): static
    {
        $this->nationalityId = $nationalityId;

        return $this;
    }

    public function getNationalityOtherId(): ?int
    {
        return $this->nationalityOtherId;
    }

    public function setNationalityOtherId(?int $nationalityOtherId): static
    {
        $this->nationalityOtherId = $nationalityOtherId;

        return $this;
    }
}

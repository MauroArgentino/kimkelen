<?php

namespace App\Api\Dto;

use App\Entity\Person;

/** Datos personales expuestos por la API; nunca el objeto Doctrine. */
final class PersonSummary
{
    public function __construct(
        public readonly int $id,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly ?string $identificationNumber,
        public readonly ?string $email,
        public readonly ?string $phone,
        public readonly ?string $cuil,
        public readonly bool $isActive,
    ) {
    }

    public static function empty(): self
    {
        return new self(0, '', '', null, null, null, null, false);
    }

    public static function fromEntity(Person $person): self
    {
        return new self(
            $person->getId(),
            $person->getFirstname(),
            $person->getLastname(),
            $person->getIdentificationNumber(),
            $person->getEmail(),
            $person->getPhone(),
            $person->getCuil(),
            (bool) $person->getIsActive(),
        );
    }
}

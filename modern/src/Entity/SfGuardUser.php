<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Usuario del legacy sfGuard, adaptado a Symfony Security.
 *
 * Antes era un stub con solo username porque las FKs del modelo legacy lo
 * necesitaban. Ahora storage de credenciales + roles mínimos.
 */
#[ORM\Entity]
#[ORM\Table(name: 'sf_guard_user')]
class SfGuardUser implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'username', type: Types::STRING, length: 255, nullable: false)]
    private string $username;

    #[ORM\Column(name: 'password', type: Types::STRING, length: 255, nullable: false, options: ['default' => ''])]
    private string $password = '';

    #[ORM\Column(name: 'is_active', type: Types::BOOLEAN, nullable: false, options: ['default' => true])]
    private bool $isActive = true;

    #[ORM\Column(name: 'is_super_admin', type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isSuperAdmin = false;

    #[ORM\Column(name: 'must_change_password', type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $mustChangePassword = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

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

    public function getUserIdentifier(): string
    {
        return $this->username;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function isSuperAdmin(): bool
    {
        return $this->isSuperAdmin;
    }

    public function setIsSuperAdmin(bool $isSuperAdmin): static
    {
        $this->isSuperAdmin = $isSuperAdmin;

        return $this;
    }

    public function mustChangePassword(): bool
    {
        return $this->mustChangePassword;
    }

    public function setMustChangePassword(bool $mustChangePassword): static
    {
        $this->mustChangePassword = $mustChangePassword;

        return $this;
    }

    /** @return array<int, string> */
    public function getRoles(): array
    {
        $roles = ['ROLE_USER'];
        if ($this->isSuperAdmin) {
            $roles[] = 'ROLE_ADMIN';
        }

        return $roles;
    }

    public function eraseCredentials(): void
    {
        // No hay datos sensibles temporales en esta entidad.
    }
}

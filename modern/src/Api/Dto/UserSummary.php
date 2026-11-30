<?php

namespace App\Api\Dto;

final class UserSummary
{
    /**
     * @param array<int, string> $roles
     */
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly bool $isActive,
        public readonly bool $isSuperAdmin,
        public readonly bool $mustChangePassword,
        public readonly array $roles,
    ) {
    }
}

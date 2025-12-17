<?php

namespace App\Domain\Entities;

class User
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        private string $passwordHash
    ) {
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }
}

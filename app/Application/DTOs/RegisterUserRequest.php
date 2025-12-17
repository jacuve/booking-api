<?php

namespace App\Application\DTOs;

class RegisterUserRequest
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password
    ) {}
}

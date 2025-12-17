<?php

namespace App\Application\DTOs;

class LoginUserRequest
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}

<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\User;

interface UserRepository
{
    public function save(User $user): User;
    public function findByEmail(string $email): ?User;

    public function createApiToken(User $user, string $tokenName = 'api'): string;
}

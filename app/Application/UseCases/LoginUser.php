<?php

namespace App\Application\UseCases;

use App\Domain\Repositories\UserRepository;
use App\Application\DTOs\LoginUserRequest;

class LoginUser
{
    public function __construct(private UserRepository $userRepository) {}

    public function execute(LoginUserRequest $dto)
    {
        $user = $this->userRepository->findByEmail($dto->email);

        if (!$user || !$user->verifyPassword($dto->password)) {
            throw new \Exception('Invalid credentials');
        }

        return $user->createToken('api-token')->plainTextToken;
    }
}

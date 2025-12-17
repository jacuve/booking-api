<?php

namespace App\Application\UseCases;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;
use App\Application\DTOs\RegisterUserRequest;

class RegisterUser
{
    public function __construct(private UserRepository $userRepository) {}

    public function execute(RegisterUserRequest $dto): User
    {
        if ($this->userRepository->findByEmail($dto->email)) {
            throw new \Exception('Email already exists');
        }

        $passwordHash = password_hash($dto->password, PASSWORD_BCRYPT);
        $user = new User($dto->name, $dto->email, $passwordHash);

        return $this->userRepository->save($user);
    }
}

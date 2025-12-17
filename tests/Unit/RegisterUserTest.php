<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Domain\Entities\User;
use App\Application\UseCases\RegisterUser;
use App\Application\DTOs\RegisterUserRequest;

class InMemoryUserRepository implements \App\Domain\Repositories\UserRepository
{
    private array $users = [];

    public function save(User $user): User
    {
        $this->users[$user->email] = $user;
        return $user;
    }

    public function findByEmail(string $email): ?User
    {
        return $this->users[$email] ?? null;
    }
}

class RegisterUserTest extends TestCase
{
    public function test_register_user_success()
    {
        $repo = new InMemoryUserRepository();
        $useCase = new RegisterUser($repo);

        $dto = new RegisterUserRequest('John','john@example.com','secret');
        $user = $useCase->execute($dto);

        $this->assertEquals('John', $user->name);
        $this->assertEquals('john@example.com', $user->email);
    }

    public function test_register_user_duplicate_email()
    {
        $this->expectException(\Exception::class);

        $repo = new InMemoryUserRepository();
        $useCase = new RegisterUser($repo);

        $dto = new RegisterUserRequest('John','john@example.com','secret');
        $useCase->execute($dto);

        $dto2 = new RegisterUserRequest('Jane','john@example.com','1234');
        $useCase->execute($dto2);
    }
}

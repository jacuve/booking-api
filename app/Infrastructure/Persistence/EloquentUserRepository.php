<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use App\Infrastructure\Persistence\UserModel;


class EloquentUserRepository implements UserRepository
{
    public function save(User $user): User
    {
        // Crea o actualiza un UserModel
        $model = UserModel::updateOrCreate(
            ['email' => $user->email],
            [
                'name' => $user->name,
                'password' => $user->getPasswordHash(), // ya hashed
            ]
        );

        return $this->mapToDomain($model);
    }

    public function findByEmail(string $email): ?User
    {
        $model = UserModel::where('email', $email)->first();

        if (!$model) {
            return null;
        }

        return $this->mapToDomain($model);
    }

    /**
     * Opcional: genera token API con Sanctum
     */
    public function createApiToken(User $user, string $tokenName = 'api'): string
    {
        $model = UserModel::where('email', $user->email)->firstOrFail();
        return $model->createToken($tokenName)->plainTextToken;
    }

    /**
     * Mapea Eloquent Model → Entidad de Dominio
     */
    private function mapToDomain(UserModel $model): User
    {
        return new User(
            name: $model->name,
            email: $model->email,
            passwordHash: $model->password
        );
    }
}

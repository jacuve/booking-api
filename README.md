
# Proyecto API con Laravel 

Proyecto con laravel, y arquitectura limpia, para desacoplar el framework del dominio.

## Estructura de directorios :

app/
├── Application/
│   ├── DTOs/
│   │   ├── RegisterUserRequest.php
│   │   └── LoginUserRequest.php
│   └── UseCases/
│       ├── RegisterUser.php
│       └── LoginUser.php
│
├── Domain/
│   ├── Entities/
│   │   └── User.php
│   └── Repositories/
│       └── UserRepository.php
│
├── Infrastructure/
│   └── Persistence/
│       ├── UserModel.php
│       └── EloquentUserRepository.php
│
└── Http/
    └── Controllers/
        └── AuthController.php

routes/
└── api.php

## Flujo de dependencias

[Http\Controllers\AuthController]
           │
           ▼
[Application\UseCases\RegisterUser/LoginUser]
           │
           ▼
[Domain\Repositories\UserRepository]
           │
           ▼
[Infrastructure\Persistence\EloquentUserRepository]
           │
           ▼
[Infrastructure\Persistence\UserModel] (Eloquent)


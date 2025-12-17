<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Application\UseCases\RegisterUser;
use App\Application\UseCases\LoginUser;
use App\Application\DTOs\RegisterUserRequest;
use App\Application\DTOs\LoginUserRequest;
use App\Domain\Repositories\UserRepository;

class AuthController extends Controller
{
    public function register(
        Request $request, 
        RegisterUser $registerUser,
        UserRepository $userRepository        
        )
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        $dto = new RegisterUserRequest(
            $request->name,
            $request->email,
            $request->password
        );

        $user = $registerUser->execute($dto);
        $token = $userRepository->createApiToken($user, 'register');
        return response()->json([
            'token' => $token,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
        ], Response::HTTP_CREATED);
    }

    public function login(
        Request $request, 
        LoginUser $loginUser,
        UserRepository $userRepository)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $dto = new LoginUserRequest(
            $request->email,
            $request->password
        );

        $user = $loginUser->execute($dto);
        $token = $userRepository->createApiToken($user, 'login');
        return response()->json([
            'token' => $token,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out'
        ]);
    }
}

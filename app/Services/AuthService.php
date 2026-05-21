<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
   public function register($name, $email, $password)
    {
        $user = User::register($name, $email, $password);

        return $user->generateTokens();
    }

    public function login($email, $password)
    {
        $user = User::login($email, $password);

        Auth::login($user);

        return $user->generateTokens();
    }

    public function refresh($refreshToken)
    {
        $token = User::findRefreshToken($refreshToken);

        return $token->tokenable->generateTokens();
    }

    public function logout(User $user)
    {
        return $user->logout();
    }
}



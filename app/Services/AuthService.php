<?php

namespace App\Services;

use App\Exceptions\AuthException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{

    /**
     * @throws AuthException
     */
    public function login(array $data)
    {
        $user = User::where('login', $data['login'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new AuthException('Пользователь с таким паролем или паролем не найден');
        }

        return $user;
    }
}

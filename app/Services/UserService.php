<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function getAllUsers(): array
    {
       return User::all()->toArray();
    }

    public function getUserById(int $id): array
    {
        $user = User::with('roles')->find($id);

        if (!$user) {
            return [];
        }

        return $user->toArray();
    }

}

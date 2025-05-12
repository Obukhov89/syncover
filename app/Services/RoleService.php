<?php


namespace App\Services;


use App\Models\User;

class RoleService
{
    public function getUserRoles(User $user): array
    {
        return $user->roles->map(fn($role) => [
            'id' => $role->id,
            'name' => $role->name,
        ])->toArray();
    }
}

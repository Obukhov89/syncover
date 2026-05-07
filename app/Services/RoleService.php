<?php


namespace App\Services;


use App\Models\User;
use App\Models\Role;

class RoleService
{

    public function getRoles(): array
    {
        return Role::all()->toArray();
    }

    public function getUserRoles(User $user): array
    {
        return $user->roles->map(fn($role) => [
            'id' => $role->id,
            'name' => $role->name,
        ])->toArray();
    }
}

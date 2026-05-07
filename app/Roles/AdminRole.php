<?php

namespace App\Roles;

use App\Contracts\RoleInterface;
use App\Models\User;

class AdminRole implements RoleInterface
{
    protected User $user;


    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function getDashBoardData(): array
    {
        return array();
    }

    public function canCreateJournal(): bool
    {
        return true;
    }

    public function canViewJournal(): bool
    {
        return true;
    }

    public function canEditJournal(): bool
    {
        return true;
    }

    public function canDeleteJournal(): bool
    {
        return true;
    }

    public function canCreateCourse(): bool
    {
        return true;
    }

    public function canViewCourse(): bool
    {
        return true;
    }

    public function canEditCourse(): bool
    {
        return true;
    }

    public function canDeleteCourse(): bool
    {
        return true;
    }

    public function canCreateUser(): bool
    {
        return true;
    }

    public function canViewUser(): bool
    {
        return true;
    }

    public function canEditUser(): bool
    {
        return true;
    }

    public function canDeleteUser(): bool
    {
        return true;
    }

    public function canCreateTests(): bool
    {
        return true;
    }

    public function canViewTests(): bool
    {
        return true;
    }
    public function canEditTests(): bool
    {
        return true;
    }

    public function canDeleteTests(): bool
    {
        return true;
    }

    public function getFrontendData(): array
    {
        return [
            'id' => $this->user->roles->first()->id,
            'name' => 'Администратор',
            'system_name' => 'admin',
            'permissions' => ['manage_users', 'edit_all', 'view_logs'],
            'dashboard_config' => [
                'widgets' => ['users_stats', 'system_logs', 'reports'],
            ],
        ];
    }
}

<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;
interface RoleInterface
{
    public function getDashBoardData(): array;
    public function canCreateJournal(): bool;
    public function canViewJournal(): bool;
    public function canEditJournal(): bool;
    public function canDeleteJournal(): bool;
    public function canCreateCourse(): bool;
    public function canViewCourse(): bool;
    public function canEditCourse(): bool;
    public function canDeleteCourse(): bool;
    public function canCreateUser(): bool;
    public function canViewUser(): bool;
    public function canEditUser(): bool;
    public function canDeleteUser(): bool;
    public function canCreateTests(): bool;
    public function canViewTests(): bool;
    public function canEditTests(): bool;
    public function canDeleteTests(): bool;

    public function getFrontendData(): array;
}

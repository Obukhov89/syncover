<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PermissionService
{
    public function getPermissionsAndRoles(): array
    {
        return DB::table('roles')
            ->leftJoin('role_permission_action', 'roles.id', '=', 'role_permission_action.role_id')
            ->leftJoin('permissions', 'permissions.id', '=', 'role_permission_action.permission_id')
            ->leftJoin('resolution_actions', 'resolution_actions.id', '=', 'role_permission_action.action_id')
            ->select([
                'roles.id as roles_id',
                'roles.name as roles_name',
                'permissions.id as permission_id',
                'permissions.name as permission_name',
                'permissions.code as permission_code',
                'resolution_actions.id as action_id',
                'resolution_actions.name as action_name',
                'resolution_actions.code as action_code',
            ])
            ->get()
            ->toArray();
    }
}

<?php

namespace App\Http\Controllers;
use Illuminate\Http\JsonResponse;

use App\Services\PermissionService;
use App\Services\ResolutionActionService;
use App\Services\RoleService;

class PermissionController extends Controller
{
    protected RoleService $roleService;
    protected PermissionService $permissionService;
    protected ResolutionActionService $resolutionActionService;

    public function __construct(
        PermissionService       $permissionService,
        ResolutionActionService $resolutionActionService,
        RoleService             $roleService
    )
    {
        $this->permissionService = $permissionService;
        $this->resolutionActionService = $resolutionActionService;
        $this->roleService = $roleService;
    }

    public function getPermissionsAndActions(): JsonResponse
    {
        $roles = $this->roleService->getRoles();
        $resolutions = $this->resolutionActionService->getActions();
        $result = [
            'roles' => $roles,
            'resolutions' => $resolutions
        ];
        return response()->json($result);
    }
}

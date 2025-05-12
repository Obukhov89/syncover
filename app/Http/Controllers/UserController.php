<?php


namespace App\Http\Controllers;


use App\Exceptions\AuthException;
use App\Services\AuthService;
use App\Services\RoleService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected AuthService $authService;
    protected RoleService $roleService;

    public function __construct(AuthService $authService, RoleService $roleService)
    {
        $this->authService = $authService;
        $this->roleService = $roleService;
    }

    public function login(Request $request)
    {
        try {
            $dataUser = $request->only('login', 'password');
            $user = $this->authService->login($dataUser);
            $roles = $this->roleService->getUserRoles($user);

            return response()->json([
                'user' => $user,
                'roles' => $roles,
            ]);

        } catch (AuthException $e) {
            return $e->notFoundException();
        }
    }
}

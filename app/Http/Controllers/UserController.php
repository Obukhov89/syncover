<?php


namespace App\Http\Controllers;


use App\Exceptions\AuthException;
use App\Services\AuthService;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected AuthService $authService;
    protected RoleService $roleService;
    protected UserService $userService;

    public function __construct(AuthService $authService, RoleService $roleService, UserService $userService)
    {
        $this->authService = $authService;
        $this->roleService = $roleService;
        $this->userService = $userService;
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

    public function getAllUsers()
    {
        $arrUsers = $this->userService->getAllUsers();
        return response()->json($arrUsers);
    }

    public function getUserById(Request $request)
    {
        try {
            $user_id = $request->input('user_id');
            $user_data = $this->userService->getUserById((int) $user_id);
            return response()->json($user_data);
        } catch (AuthException $e) {
            return $e->notFoundException();
        }
    }
}

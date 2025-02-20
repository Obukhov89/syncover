<?php


namespace App\Http\Controllers;


use App\Exceptions\AuthException;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(Request $request)
    {
        try {
            $dataUser = $request->only('login', 'password');
            $user = $this->authService->login($dataUser);
            return response()->json($user);

        } catch (AuthException $e) {
            return $e->render();
        }
    }
}

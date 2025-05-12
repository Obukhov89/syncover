<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class AuthException extends Exception
{
    public function notFoundException(): JsonResponse
    {
        return response()->json(['error' => $this->getMessage()], 404);
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AuthController as WebAuthController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends WebAuthController
{
    public function registration(Request $request)
    {
        $user = $this->registerUser($request);

        return response()->json(['user' => $user], 201);
    }

    public function authenticate(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Неверный email или пароль.'], 401);
        }

        return response()->json([
            'user' => $user,
            'token' => $user->createToken('api')->plainTextToken,
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token instanceof \Laravel\Sanctum\PersonalAccessToken) {
            $token->delete();
        } else {
            return response()->json(['message' => 'Необходим Bearer-токен.'], 401);
        }

        return response()->json(['message' => 'Выход выполнен.']);
    }
}

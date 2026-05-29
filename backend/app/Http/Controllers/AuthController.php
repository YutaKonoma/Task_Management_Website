<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        \Log::debug("ログイン中");
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            // Sanctumでトークンを発行
            $token = $user->createToken('admin-token')->plainTextToken;

            return response()->json(['token' => $token], 200);
        }
        return response()->json(['message' => 'Unauthorized'], 401);
    }
}

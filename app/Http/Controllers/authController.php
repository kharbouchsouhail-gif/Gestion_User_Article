<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class authController extends Controller
{
    public function register(Request $request)
    {
        $userRegister = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password')
        ]);
        return response()->json($userRegister, 201);
    }

    public function login(Request $request)
    {
        $userLogin = User::where("email", $request->input("email"))->first();
        if (!$userLogin) {
            return response()->json(["message" => "User not found"], 200);
        }
        if ($userLogin->password != $request->input("password")) {
            return response()->json(["message" => "Invalid credentials"], 401);
        }
        $token = $userLogin->createToken('auth_token')->plainTextToken;
        return response()->json([
            'user' => $userLogin,
            'token' => $token
        ]);
    }
}

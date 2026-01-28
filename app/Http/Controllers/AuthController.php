<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validEmail = 'admin@example.com';
        $validPassword = 'password123';

        $email = $request->input('email');
        $password = $request->input('password');

        if ($email === $validEmail && $password === $validPassword) {
            return response()->json([
                'token' => 'secret-token-123',
                'message' => 'Login successful'
            ], 200);
        }

        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }

    public function logout()
    {
        return response()->json([
            'message' => 'Logout successful'
        ], 200);
    }
}

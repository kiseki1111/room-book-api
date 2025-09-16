<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari pengguna
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Coba untuk mengotentikasi pengguna
        if (!Auth::attempt($credentials)) {
            // Jika email atau password salah, kirim response error
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        // 3. Jika berhasil, ambil data user dan buatkan token
        $user = $request->user();
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Kirim response sukses beserta token
        return response()->json([
            'message' => 'Login berhasil',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }
}
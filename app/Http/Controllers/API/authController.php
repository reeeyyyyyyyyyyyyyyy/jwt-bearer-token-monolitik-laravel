<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Handle user login and token generation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        // 1. Validasi input email dan password
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Coba autentikasi pengguna
        if (! Auth::attempt($credentials)) {
            // Jika autentikasi gagal
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Email atau Password salah. Silakan coba lagi.'
            ], 401);
        }

        // 3. Ambil objek user yang berhasil login
        $user = Auth::user();

        // 4. Buat token baru menggunakan Sanctum
        // 'api-token' adalah nama token, dan ['read', 'write'] adalah abilities (opsional)
        $token = $user->createToken('api-token', ['read', 'write'])->plainTextToken;

        // 5. Kirim respons sukses dengan token
        return response()->json([
            'success' => true,
            'message' => 'Login berhasil. Gunakan token ini sebagai Bearer Token untuk akses API.',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    /**
     * Handle user logout (delete token).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        // Hapus token yang digunakan untuk request saat ini
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil. Token telah dihapus.'
        ], 200);
    }
}
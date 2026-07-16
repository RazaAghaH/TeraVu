<?php

// ============================================================
// Middleware: CheckBasicAuth
// Fungsi    : Validasi Basic Auth (Base64 email:password)
// Proyek    : Eco Step – Carbon Tracker
// ============================================================

// FILE TERPISAH: app/Http/Middleware/CheckBasicAuth.php
// namespace App\Http\Middleware;

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CheckBasicAuth
{
    /**
     * Handle an incoming request.
     * Validasi login menggunakan header Authorization: Basic base64(email:password)
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Ambil header Authorization
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Basic ')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Basic Auth diperlukan. Gunakan format email:password.',
            ], 401)->header('WWW-Authenticate', 'Basic realm="API Access"');
        }

        // 2. Decode Base64 (mengambil email dan password)
        $credentials = base64_decode(substr($authHeader, 6));
        $parts = explode(':', $credentials, 2);

        if (count($parts) < 2) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Format Basic Auth tidak valid.',
            ], 401);
        }

        [$email, $password] = $parts;

        // 3. Cari user di database berdasarkan email
        $user = User::where('email', $email)->first();

        // 4. Validasi password
        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password salah.',
            ], 401);
        }

        // 5. Simpan data user ke request agar bisa digunakan di controller
        $request->attributes->set('basic_auth_user', $user);

        return $next($request);
    }
}
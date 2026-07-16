<?php
// ============================================================
// Middleware: CheckApiKey
// Fungsi    : Validasi X-API-Key pada header request
// Proyek    : Eco Step – Carbon Tracker
// ============================================================

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class CheckApiKey
{
    /**
     * Endpoint yang dilindungi oleh API Key (tambahan di atas JWT)
     * Kirim header: X-API-Key: ecs_live_sk_xxxxx
     */
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-Key');

        if (!$apiKey) {
            return response()->json([
                'status'  => 'error',
                'message' => 'API Key tidak ditemukan. Sertakan header X-API-Key.',
            ], 401);
        }

        $user = User::where('api_key', $apiKey)->first();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'API Key tidak valid.',
            ], 403);
        }

        // Simpan user ke request agar tersedia di controller
        $request->attributes->set('api_key_user', $user);

        return $next($request);
    }
}


// ============================================================
// Middleware: CheckBasicAuth
// Fungsi    : Validasi Basic Auth (Base64 email:password)
// Proyek    : Eco Step – Carbon Tracker
// ============================================================

// FILE TERPISAH: app/Http/Middleware/CheckBasicAuth.php
// namespace App\Http\Middleware;

/*
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CheckBasicAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Ambil header Authorization
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Basic ')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Basic Auth diperlukan.',
            ], 401)->header('WWW-Authenticate', 'Basic realm="EcoStep API"');
        }

        // Decode Base64
        $decoded     = base64_decode(substr($authHeader, 6));
        [$email, $password] = explode(':', $decoded, 2);

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password salah (Basic Auth).',
            ], 401);
        }

        $request->attributes->set('basic_auth_user', $user);

        return $next($request);
    }
}
*/

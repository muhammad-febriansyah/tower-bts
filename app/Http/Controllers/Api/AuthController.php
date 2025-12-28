<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register new user (All roles except admin)
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'no_hp' => 'required|string|max:20',
            'role' => 'required|in:engineer,mitra,rss,hd_rss,manager_operasional_rss',
        ]);

        $validated['password'] = \Hash::make($validated['password']);
        $validated['is_active'] = 0; // Inactive by default, need admin approval

        $user = User::create($validated);

        return response()->json([
            'message' => 'Registrasi berhasil! Akun Anda menunggu persetujuan admin.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ], 201);
    }

    /**
     * Login user and create token
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password yang Anda masukkan salah.'],
            ]);
        }

        if (!$user->is_active) {
            return response()->json([
                'message' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
            ], 403);
        }

        if (!in_array($user->role, ['engineer', 'rss', 'hd_rss'])) {
            return response()->json([
                'message' => 'Role Anda tidak memiliki akses ke aplikasi mobile.',
            ], 403);
        }

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'no_hp' => $user->no_hp,
                'whatsapp' => $user->whatsapp,
                'area_kerja' => $user->area_kerja,
                'is_active' => $user->is_active,
                'company_name' => $user->company_name,
            ],
            'token' => $token,
        ]);
    }

    /**
     * Get authenticated user profile
     */
    public function profile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'no_hp' => $user->no_hp,
                'whatsapp' => $user->whatsapp,
                'alamat' => $user->alamat,
                'area_kerja' => $user->area_kerja,
                'is_active' => $user->is_active,
                'budget_balance' => $user->budget_balance,
                'company_name' => $user->company_name,
                'contract_number' => $user->contract_number,
                'contract_start' => $user->contract_start?->format('Y-m-d'),
                'contract_end' => $user->contract_end?->format('Y-m-d'),
                'created_at' => $user->created_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'no_hp' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'no_hp' => $user->no_hp,
                'whatsapp' => $user->whatsapp,
                'alamat' => $user->alamat,
            ],
        ]);
    }

    /**
     * Logout user (Revoke token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Berhasil logout',
        ]);
    }

    /**
     * Logout from all devices (Revoke all tokens)
     */
    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out from all devices successfully',
        ]);
    }

    /**
     * Get list of engineers for assignment
     * Only HD_RSS, RSS, and Manager can access this
     */
    public function getEngineers(Request $request)
    {
        $engineers = User::where('role', 'engineer')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'area_kerja', 'company_name']);

        return response()->json([
            'users' => $engineers,
        ]);
    }
}

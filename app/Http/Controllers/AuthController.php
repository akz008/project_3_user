<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── REGISTER ──────────────────────────────
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:4',
            'no_hp'    => 'required',
        ]);

        $user = User::create([
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'no_hp'     => $request->no_hp,
            'phone'     => $request->no_hp, // simpan di keduanya agar konsisten
            'email'     => $request->email ?? '',
            'address'   => $request->address ?? '',
            'birthdate' => null,
            'photo'     => null,
        ]);

        return response()->json([
            'message' => 'Akun berhasil dibuat!',
            'user'    => $user,
        ], 201);
    }

    // ── LOGIN ─────────────────────────────────
    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Username atau password salah!'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    // ── GET PROFILE ───────────────────────────
    public function getProfile(Request $request)
    {
        return response()->json($request->user());
    }

    // ── UPDATE PROFILE (CRUD - Update) ────────
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $user->update([
            'email'     => $request->email     ?? $user->email,
            'phone'     => $request->phone     ?? $user->phone,
            'no_hp'     => $request->phone     ?? $user->no_hp, // sync keduanya
            'address'   => $request->address   ?? $user->address,
            'birthdate' => $request->birthdate ?? $user->birthdate,
            'photo'     => $request->photo     ?? $user->photo,
        ]);

        // Ambil ulang data terbaru dari database
        $user->refresh();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user'    => $user,
        ]);
    }

    // ── LOGOUT ────────────────────────────────
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
}
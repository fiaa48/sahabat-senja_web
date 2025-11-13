<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthMobileController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:perawat,keluarga',
            'no_telepon' => 'required|string',
            'alamat' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid login details'
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    public function loginWithGoogle(Request $request)
{
    $request->validate([
        'firebase_uid' => 'required|string',
        'name' => 'nullable|string',
        'email' => 'nullable|email',
        'profile_photo' => 'nullable|string',
    ]);

    // Cek apakah user sudah pernah ada
    $user = User::where('firebase_uid', $request->firebase_uid)->first();

    if (!$user) {
        // Jika belum ada, buat user baru
        $user = User::create([
            'firebase_uid' => $request->firebase_uid,
            'name' => $request->name ?? 'Pengguna Baru',
            'email' => $request->email,
            'profile_photo' => $request->profile_photo,
            'role' => 'keluarga', // default role
            'password' => Hash::make(uniqid()), // isi random biar nggak null
            'no_telepon' => '-',
            'alamat' => '-',
        ]);
    }

    // Buat Sanctum token
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login via Google berhasil',
        'user' => $user,
        'access_token' => $token,
        'token_type' => 'Bearer',
    ]);
}

}
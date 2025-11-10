<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Register user baru
     *
     * @group Authentication
     * @bodyParam name string required Nama user
     * @bodyParam email string required Email yang valid dan unik
     * @bodyParam password string required Minimal 6 karakter
     * @bodyParam phone string Nomor telepon (opsional)
     * @bodyParam role string Role user (admin/organizer/customer) Example: customer
     *
     * @response 201 {
     *   "user": {
     *     "id": 1,
     *     "name": "Test User",
     *     "email": "user@example.com"
     *   },
     *   "token": "2|fjdklsaf..."
     * }
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => ['required', Password::min(6)],
            'phone' => 'nullable',
            'role' => 'in:admin,organizer,customer'
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }

    /**
     * Login user
     *
     * @group Authentication
     * @bodyParam email string required Email user
     * @bodyParam password string required Password user
     *
     * @response 200 {
     *   "user": { "id": 1, "email": "user@example.com" },
     *   "token": "2|asdfasdf..."
     * }
     */
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $cred['email'])->first();

        if (! $user || ! Hash::check($cred['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }


    /**
     * Logout
     *
     * @group Authentication
     * @authenticated
     *
     * @response {
     *  "message": "Logged out"
     * }
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    /**
     * Get logged-in user profile
     *
     * @group Authentication
     * @authenticated
     *
     * @response {
     *   "id": 1,
     *   "name": "Test User",
     *   "email": "user@example.com"
     * }
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthApiController extends Controller
{
    public function signup(SignupRequest $request)
    {

        $profileImagePath = null;
        $nationalIdPath = null;

        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('users/profile_images', 'public')
            ;
        }
        if ($request->hasFile('national_id_image')) {
            $nationalIdPath = $request->file('national_id_image')->store('users/national_ids', 'public')
            ;
        }
        $user = new User();
        $user->first_name = $request->input('first_name');
        $user->last_name = $request->input('last_name');
        $user->phone = $request->input('phone');
        $user->birth_date = $request->input('birth_date');
        $user->password = $request->input('password');
        $user->profile_image = $profileImagePath ?? null;
        $user->national_id_image = $nationalIdPath ?? null;
        $user->save();

        return response()->json([
            'message' => 'Signup successfuly!',
            'user' => $user
        ], 201);

    }
    // login => phone && password
    public function login(LoginRequest $request)
    {
        $user = User::where('phone', $request->phone)->first();

        if ($user && $user->status !== 'active') {
            return response()->json([
                'message' => 'Your account is not activated yet.'
            ], 403);
        }

        $credentials = $request->only('phone', 'password');
        $token = auth('api')->attempt($credentials);

        if (!$token) {
            return response()->json(['message' => "Invalid phone or password"], 401);
        }
        return response()->json([
            'access_token' => $token,
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }
    // logOut
    public function logout()
    {
        auth('api')->logout();
        return response()->json(['message' => "logged out successfully!"]);
    }
    // refresh token
    public function refresh()
    {
        $refreshToken = auth('api')->refresh();
        return response()->json([
            'refresh_token' => $refreshToken,
            'expires_in' => auth()->guard('api')->factory()->getTTl() * 60
        ]);
    }
    // return this user (me)
    public function me()
    {
        $user = auth('api')->user();
        return response()->json($user);
    }
    public function reviews(string $userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $reviews = $user->reviews()->get();

        if ($reviews->isEmpty()) {
            return response()->json([
                'message' => 'No reviews found for this user'
            ], 404);
        }

        return response()->json([
            'message' => 'Reviews for user',
            'reviews' => $reviews
        ], 200);
    }

}


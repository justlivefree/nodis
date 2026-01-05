<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\InvalidCredentialsException;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Enums\SessionStatus;
use App\Models\Session;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $user = $request->authenticate();
        if ($user) {
            $userId = $user->id;
            Session::where('user_id', $userId)->delete();
            $session = Session::create([
                'user_id' => $userId,
                'status' => SessionStatus::Active
            ]);
            $token = auth()->getToken($session->guid);
            return response()->json([
                'token' => $token
            ]);
        }
        throw new InvalidCredentialsException();
    }

    public function register(RegisterRequest $request)
    {
        $email = $request->email;
        $user = User::whereEmail($email)->first();
        if ($user) {
            throw new BadRequestException('Email already registered');
        }
        $newUser = User::create([
            'email' => $email,
            'name' => $request->name,
            'password' => Hash::make($request->password)
        ]);
        $session = Session::create([
            'user_id' => $newUser->id,
            'status' => SessionStatus::Active
        ]);
        $token = auth()->getToken($session->guid);
        return response()->json([
            'token' => $token
        ]);
    }
}

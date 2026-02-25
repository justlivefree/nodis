<?php

namespace App\Http\Controllers;

use App\Exceptions\BadRequestException;
use App\Exceptions\InvalidCredentialsException;
use App\Exceptions\NotFoundException;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\ForgotPasswordMail;
use App\Models\Enums\SessionStatus;
use App\Models\Session;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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
        throw new InvalidCredentialsException(__('messages.invalid-credentials'));
    }

    public function register(RegisterRequest $request)
    {
        $email = $request->email;
        $user = User::whereEmail($email)->first();
        if ($user) {
            throw new BadRequestException(__('messages.email-already-registered'));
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

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $email = $request->email;
        $user = User::whereEmail($email)->first();
        if ($user) {
            $newPassword = fake()->password(8);
            $user->password = Hash::make($newPassword);
            $user->save();
            Mail::to($user)->send(new ForgotPasswordMail($newPassword))->getMessage();
            return response()->noContent();
        }
        throw new NotFoundException(__('messages.user-not-found'));
    }

    public function logout()
    {
        $user = Auth::user();
        $user->sessions()->delete();
        return response()->noContent();
    }
}

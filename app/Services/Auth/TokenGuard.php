<?php

namespace App\Services\Auth;

use App\Models\Enums\SessionStatus;
use App\Models\Session;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;

class TokenGuard implements Guard
{
    private TokenService $tokenService;

    private ?Authenticatable $userModel = null;

    private UserProvider $userProvider;

    public function __construct(Request $request, UserProvider $userProvider)
    {
        $this->tokenService = new TokenService($request);
        $this->userProvider = $userProvider;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function guest(): bool
    {
        return $this->user() === null;
    }

    public function user(): Authenticatable|null
    {
        if ($this->userModel) {
            return $this->userModel;
        }
        $sessionGuid = $this->tokenService->subject();
        $session = Session::whereGuid($sessionGuid)->whereStatus(SessionStatus::Active)->first();
        return $session?->user;
    }

    public function id(): int
    {
        return $this->userModel->getAuthIdentifier();
    }

    public function validate(array $credentials = []): bool
    {
        return $this->attempt($credentials);
    }

    public function attempt(array $credentials = []): bool
    {
        $user = $this->userProvider->retrieveByCredentials($credentials);
        if ($user === null) {
            return false;
        }
        $validation = $this->userProvider->validateCredentials($user, $credentials);
        if ($validation) {
            $this->userModel = $user;
        }
        return $validation;
    }

    public function hasUser(): bool
    {
        return $this->check();
    }

    public function setUser(Authenticatable $user): Authenticatable
    {
        $this->userModel = $user;
        return $user;
    }

    public function getToken(string $subject): string
    {
        return $this->tokenService->generate($subject);
    }
}

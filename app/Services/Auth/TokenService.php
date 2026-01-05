<?php

namespace App\Services\Auth;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;

class TokenService
{
    public ?string $token;

    private ?array $payload = null;

    public function __construct(Request $request)
    {
        $this->token = $request->header('X-Authentification-Token');
    }

    public function generate(string $subject, array $data = []): string
    {
        $payload = ['sub' => $subject] + $data;
        return JWT::encode($payload, config('token.secret'), 'HS256');
    }

    public function subject(): array|null
    {
        $this->validate();
        return $this->payload;
    }

    private function validate(): void
    {
        try {
            $this->decode();
        } catch (Exception) {
        }
    }

    private function decode(): void
    {
        if ($this->payload === null && $this->token !== null) {
            $this->payload = (array)JWT::decode($this->token, new Key(config('token.secret'), 'HS256'));
        }
    }

}

<?php

namespace App\Services;

use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Contracts\Auth\Authenticatable;
use Throwable;

class JwtService
{
    public function emitir(Authenticatable $user): array
    {
        $now = time();
        $ttl = max(1, (int) config('jwt.ttl', 60));
        $issuer = (string) config('jwt.issuer');
        $algorithm = (string) config('jwt.algo', 'HS256');

        $token = JWT::encode([
            'iss' => $issuer,
            'sub' => (string) $user->getAuthIdentifier(),
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + ($ttl * 60),
        ], $this->secret(), $algorithm);

        return ['access_token' => $token, 'token_type' => 'Bearer', 'expires_in' => $ttl * 60];
    }

    public function validar(string $token): ?array
    {
        try {
            $claims = (array) JWT::decode($token, new Key($this->secret(), (string) config('jwt.algo', 'HS256')));

            if (($claims['iss'] ?? null) !== (string) config('jwt.issuer') || ! is_string($claims['sub'] ?? null)) {
                return null;
            }

            return $claims;
        } catch (Throwable) {
            return null;
        }
    }

    private function secret(): string
    {
        $secret = (string) config('jwt.secret', '');

        if (strlen($secret) < 32) {
            throw new \RuntimeException('JWT_SECRET debe contener al menos 32 caracteres.');
        }

        return $secret;
    }
}

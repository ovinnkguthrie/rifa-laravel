<?php

namespace App\Auth;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Hash;

class RifaUserProvider implements UserProvider
{
    public function retrieveById($identifier): ?Authenticatable
    {
        $username = (string) config('rifa.username', '');
        return $username !== '' && hash_equals($username, (string) $identifier) ? $this->makeUser($username) : null;
    }

    public function retrieveByToken($identifier, $token): ?Authenticatable { return null; }
    public function updateRememberToken(Authenticatable $user, $token): void {}

    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        $username = $credentials['usuario'] ?? $credentials['username'] ?? null;
        $configured = (string) config('rifa.username', '');
        return is_string($username) && $configured !== '' && hash_equals($configured, $username) ? $this->makeUser($configured) : null;
    }

    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        $provided = $credentials['password'] ?? '';
        $configured = (string) config('rifa.password', '');
        if (! is_string($provided) || $configured === '') return false;
        $isHash = str_starts_with($configured, '$2y$') || str_starts_with($configured, '$argon2i$') || str_starts_with($configured, '$argon2id$');
        return $isHash ? Hash::check($provided, $configured) : hash_equals($configured, $provided);
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): void
    {
        // La contraseña proviene de la configuración del entorno; no hay registro persistente que actualizar.
    }

    private function makeUser(string $username): GenericUser
    {
        return new GenericUser([
            'id' => $username,
            'usuario' => $username,
            'name' => $username,
            'password' => (string) config('rifa.password', ''),
            'roles' => ['administrador'],
        ]);
    }
}

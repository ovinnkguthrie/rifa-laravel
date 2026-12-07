<?php

namespace App\Providers;

use App\Auth\RifaUserProvider;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Auth::provider('rifa', fn ($app, array $config) => new RifaUserProvider());

        Auth::viaRequest('jwt', function (Request $request) {
            $token = $request->bearerToken();
            $claims = $token ? app(JwtService::class)->validar($token) : null;

            return isset($claims['sub'])
                ? Auth::createUserProvider('users')?->retrieveById($claims['sub'])
                : null;
        });
    }

    public function boot(): void
    {
        //
    }
}

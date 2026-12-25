<?php

namespace App\Providers;
    use Inertia\Inertia;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\AdminMiddleware;
// ADD THESE TWO LINES

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureDefaults();

        Inertia::share([
            'auth' => fn() => [
                'buyer' => auth('web')->user(),
                'seller' => auth('seller')->user(),
            ],
        ]);

        // Register middleware aliases LAST
        Route::aliasMiddleware('admin', \App\Http\Middleware\AdminMiddleware::class);
        Route::aliasMiddleware('auth:web', \App\Http\Middleware\Authenticate::class);
        Route::aliasMiddleware('auth:seller', \App\Http\Middleware\Authenticate::class);

    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

}
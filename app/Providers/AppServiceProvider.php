<?php

namespace App\Providers;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\Authenticate;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach (['img', 'banners'] as $folder) {
            $seedPath = public_path($folder . '_seed');
            $targetPath = public_path($folder);

            if (File::exists($seedPath) && File::exists($targetPath)) {
                $existingFiles = array_filter(
                    File::files($targetPath),
                    fn ($file) => $file->getFilename() !== '.gitkeep'
                );
                $existingDirs = File::directories($targetPath);

                // Copy all images and subfolders once when the mounted volume is empty
                if (count($existingFiles) === 0 && count($existingDirs) === 0) {
                    File::copyDirectory($seedPath, $targetPath);
                }
            }
        }

        $this->configureDefaults();

        Inertia::share([
            'auth' => fn () => [
                'buyer' => auth('web')->user(),
                'seller' => auth('seller')->user(),
            ],
        ]);

        // Register middleware aliases LAST
        Route::aliasMiddleware('admin', AdminMiddleware::class);
        Route::aliasMiddleware('auth:web', Authenticate::class);
        Route::aliasMiddleware('auth:seller', Authenticate::class);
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

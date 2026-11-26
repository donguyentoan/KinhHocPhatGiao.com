<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use App\Models\DharmaLecture;
use App\Models\Post;
use App\Models\VegetarianRecipe;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        Route::bind('post', function (string $value) {
            return Post::query()
                ->whereKey($value)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->firstOrFail();
        });

        Route::bind('recipe', function (string $value) {
            return VegetarianRecipe::query()
                ->where('slug', $value)
                ->published()
                ->firstOrFail();
        });

        Route::bind('lecture', function (string $value) {
            return DharmaLecture::query()
                ->where('slug', $value)
                ->published()
                ->firstOrFail();
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}

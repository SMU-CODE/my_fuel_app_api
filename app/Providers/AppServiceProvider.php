<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if ($this->app->isLocal()) {
            $this->app->register(\Barryvdh\Debugbar\ServiceProvider::class);
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
        }
    }

    public function boot(): void
    {
        // إعدادات HTTPS
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS', 'on');
        }

        // إعدادات قاعدة البيانات
        Schema::defaultStringLength(191);
        Model::preventLazyLoading(!$this->app->isProduction());
        Model::shouldBeStrict(!$this->app->isProduction());

        // إعدادات API
        JsonResource::withoutWrapping();

        // تسجيل الاستعلامات في البيئة المحلية
        if ($this->app->isLocal()) {
            DB::listen(function ($query) {
                Log::channel('sql')->debug($query->sql, [
                    'bindings' => $query->bindings,
                    'time' => $query->time
                ]);
            });
        }
    }
}

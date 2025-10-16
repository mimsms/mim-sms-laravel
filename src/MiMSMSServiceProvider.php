<?php

namespace MiMSMS;

use Illuminate\Support\ServiceProvider;

class MiMSMSServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__."/config/mimsms.php", "mimsms"
        );

        $this->app->singleton(MiMSMSManager::class, function ($app) {
            return new MiMSMSManager(
                config("mimsms.username"),
                config("mimsms.api_key"),
                config("mimsms.base_url")
            );
        });

        $this->app->alias(MiMSMSManager::class, 'mimsms');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->publishes([
            __DIR__."/config/mimsms.php" => config_path("mimsms.php"),
        ], "mimsms-config");
    }
}

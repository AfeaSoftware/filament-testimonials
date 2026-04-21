<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials;

use Afea\Cms\Testimonials\Console\Commands\InstallTestimonialsCommand;
use Illuminate\Support\ServiceProvider;

final class AfeaFilamentTestimonialsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/afea-testimonials.php',
            'afea-testimonials'
        );
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'afea-testimonials');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/afea-testimonials.php' => config_path('afea-testimonials.php'),
            ], 'afea-testimonials-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'afea-testimonials-migrations');

            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->langPath('vendor/afea-testimonials'),
            ], 'afea-testimonials-translations');

            $this->commands([
                InstallTestimonialsCommand::class,
            ]);
        }
    }
}

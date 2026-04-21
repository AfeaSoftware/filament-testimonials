<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials\Console\Commands;

use Illuminate\Console\Command;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;
use function Laravel\Prompts\warning;

final class InstallTestimonialsCommand extends Command
{
    protected $signature = 'afea:install:testimonials
                            {--force : Overwrite existing configuration files}
                            {--no-migrate : Skip running database migrations}';

    protected $description = 'Publish and install the Afea Filament Testimonials module.';

    public function handle(): int
    {
        info('Installing afea/filament-testimonials...');

        $this->publishConfig();
        $this->publishTranslations();

        if (! $this->option('no-migrate')) {
            $this->runMigrations();
        }

        $this->announceNextSteps();

        info('Testimonials module installed.');

        return self::SUCCESS;
    }

    private function publishConfig(): void
    {
        $configPath = config_path('afea-testimonials.php');
        $force = (bool) $this->option('force');

        if (file_exists($configPath) && ! $force) {
            warning('config/afea-testimonials.php already exists — skipped. Use --force to overwrite.');

            return;
        }

        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-testimonials-config',
            '--force' => $force,
        ]);

        info('Published config/afea-testimonials.php.');
    }

    private function publishTranslations(): void
    {
        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-testimonials-translations',
            '--force' => (bool) $this->option('force'),
        ]);

        info('Published translations.');
    }

    private function runMigrations(): void
    {
        if (! confirm('Run testimonials migrations now?', default: true)) {
            warning('Skipped migrations. Run `php artisan migrate` later.');

            return;
        }

        $this->call('migrate', ['--force' => true]);
    }

    private function announceNextSteps(): void
    {
        $this->newLine();
        $this->line('  Next steps:');
        $this->line('    1. Register the plugin in your Filament panel:');
        $this->line('       ->plugin(\\Afea\\Cms\\Testimonials\\Filament\\TestimonialsPlugin::make())');
        $this->line('    2. Query active testimonials on the front-end:');
        $this->line('       Testimonial::active()->ordered()->get();');
        $this->newLine();
    }
}

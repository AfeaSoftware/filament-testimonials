<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials\Filament;

use Afea\Cms\Core\Filament\Plugins\BaseCmsPlugin;
use Afea\Cms\Testimonials\Filament\Resources\Testimonials\TestimonialResource;
use Filament\Panel;

final class TestimonialsPlugin extends BaseCmsPlugin
{
    public function id(): string
    {
        return 'testimonials';
    }

    public function label(): string
    {
        return 'Testimonials';
    }

    public function installCommand(): string
    {
        return 'afea:install:testimonials';
    }

    public function register(Panel $panel): void
    {
        $this->resources = [
            TestimonialResource::class,
        ];

        parent::register($panel);
    }
}

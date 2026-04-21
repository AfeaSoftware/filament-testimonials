<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials\Filament\Resources\Testimonials\Pages;

use Afea\Cms\Testimonials\Filament\Resources\Testimonials\TestimonialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestimonials extends ListRecords
{
    protected static string $resource = TestimonialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

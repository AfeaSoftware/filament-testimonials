<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials\Filament\Resources\Testimonials\Pages;

use Afea\Cms\Testimonials\Filament\Resources\Testimonials\TestimonialResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTestimonial extends EditRecord
{
    protected static string $resource = TestimonialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

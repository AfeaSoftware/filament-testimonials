<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials\Filament\Resources\Testimonials\Pages;

use Afea\Cms\Testimonials\Filament\Resources\Testimonials\TestimonialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestimonial extends CreateRecord
{
    protected static string $resource = TestimonialResource::class;
}

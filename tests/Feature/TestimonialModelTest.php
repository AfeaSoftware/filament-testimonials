<?php

declare(strict_types=1);

use Afea\Cms\Testimonials\Models\Testimonial;

it('creates a testimonial with the expected fields', function (): void {
    $t = Testimonial::create([
        'name' => 'Ahmet',
        'title' => 'Developer',
        'company' => 'Afea',
        'summary' => 'Short blurb',
        'content' => '<p>Long story.</p>',
        'order' => 1,
        'is_active' => true,
    ]);

    expect($t->fresh())
        ->name->toBe('Ahmet')
        ->title->toBe('Developer')
        ->company->toBe('Afea')
        ->summary->toBe('Short blurb')
        ->is_active->toBeTrue();
});

it('exposes active and ordered scopes', function (): void {
    Testimonial::create(['name' => 'A', 'is_active' => true, 'order' => 3]);
    Testimonial::create(['name' => 'B', 'is_active' => true, 'order' => 1]);
    Testimonial::create(['name' => 'C', 'is_active' => false, 'order' => 2]);

    $list = Testimonial::query()->active()->ordered()->get();

    expect($list)->toHaveCount(2)
        ->and($list->pluck('name')->all())->toBe(['B', 'A']);
});

it('registers the configured thumbnail and video collections', function (): void {
    config([
        'afea-testimonials.media.thumbnail_collection' => 'custom/thumbs',
        'afea-testimonials.media.video_collection' => 'custom/videos',
    ]);

    $t = Testimonial::create(['name' => 'X']);

    $names = collect($t->getRegisteredMediaCollections())->pluck('name')->all();

    expect($names)->toContain('custom/thumbs', 'custom/videos');
});

it('reports hasVideo() false when no video is attached', function (): void {
    $t = Testimonial::create(['name' => 'X']);

    expect($t->hasVideo())->toBeFalse();
});

it('casts is_active to bool and order to int', function (): void {
    $t = Testimonial::create(['name' => 'X', 'is_active' => 1, 'order' => '5']);

    expect($t->fresh()->is_active)->toBeTrue()
        ->and($t->fresh()->order)->toBe(5);
});

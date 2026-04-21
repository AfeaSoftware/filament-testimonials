<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Testimonial extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'title',
        'company',
        'summary',
        'content',
        'is_active',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function registerMediaCollections(): void
    {
        $thumbnail = (string) config('afea-testimonials.media.thumbnail_collection', 'testimonials/thumbnails');
        $video = (string) config('afea-testimonials.media.video_collection', 'testimonials/videos');
        $disk = config('afea-testimonials.media.disk');

        $thumb = $this->addMediaCollection($thumbnail)->singleFile();
        $vid = $this->addMediaCollection($video)->singleFile();

        if ($disk !== null) {
            $thumb->useDisk((string) $disk);
            $vid->useDisk((string) $disk);
        }
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $collection = (string) config('afea-testimonials.media.thumbnail_collection', 'testimonials/thumbnails');
        [$previewWidth, $previewHeight] = config('afea-testimonials.media.preview_size', [300, 300]);

        $this->addMediaConversion('preview')
            ->fit(Fit::Contain, (int) $previewWidth, (int) $previewHeight)
            ->format('webp')
            ->performOnCollections($collection)
            ->nonQueued();

        $this->addMediaConversion('webp')
            ->format('webp')
            ->performOnCollections($collection)
            ->nonQueued();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }

    public function hasVideo(): bool
    {
        return $this->getFirstMedia(
            (string) config('afea-testimonials.media.video_collection', 'testimonials/videos')
        ) !== null;
    }
}

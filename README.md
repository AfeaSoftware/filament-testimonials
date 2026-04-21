# afea/filament-testimonials

Testimonials module for the Afea Filament CMS package ecosystem.

Ships:

- `Testimonial` model — photo + optional video via Spatie media collections
- Reorderable Filament v4 `TestimonialResource`
- `TestimonialsPlugin`
- `afea:install:testimonials` installer

## Installation

```bash
composer require afea/filament-testimonials
php artisan afea:install:testimonials
```

Register in `AdminPanelProvider`:

```php
->plugin(\Afea\Cms\Testimonials\Filament\TestimonialsPlugin::make())
```

## Three common scenarios

### 1. Render active testimonials on the home page

```php
use Afea\Cms\Testimonials\Models\Testimonial;

$quotes = Testimonial::query()->active()->ordered()->get();
```

### 2. Video testimonials only

```php
$videoQuotes = Testimonial::query()
    ->active()
    ->ordered()
    ->get()
    ->filter(fn (Testimonial $t) => $t->hasVideo());
```

### 3. Model override with a custom scope

```php
class Testimonial extends \Afea\Cms\Testimonials\Models\Testimonial
{
    public function scopeFeatured($q)
    {
        return $q->active()->where('order', '<=', 3);
    }
}
```

```php
'models' => ['testimonial' => \App\Models\Testimonial::class],
```

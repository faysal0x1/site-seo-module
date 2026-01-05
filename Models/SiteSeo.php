<?php

namespace App\Modules\SiteSeo\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SiteSeo extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $table = 'site_seos';

    protected $fillable = [
        // Basic Meta Tags
        'meta_title',
        'meta_author',
        'meta_keyword',
        'meta_description',
        'meta_robots',
        'canonical_url',

        // Open Graph Tags
        'og_title',
        'og_description',
        'og_type',
        'og_url',
        'og_image',
        'og_image_alt',
        'og_site_name',
        'og_locale',

        // Twitter Card Tags
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'twitter_site',
        'twitter_creator',

        // Favicon and Icons
        'favicon',
        'apple_touch_icon',
        'manifest_icon',

        // Additional Meta
        'theme_color',
        'author',
        'copyright',
        'language',

        // Structured Data
        'schema_markup',

        // Tracking Scripts
        'google_analytics',
        'fb_pixel_id',
        'additional_tracking_scripts',
    ];

    protected $casts = [
        // Add your casts here
    ];

    protected $appends = [
        'og_image_url',
        'twitter_image_url',
        'favicon_url',
        'apple_touch_icon_url',
        'manifest_icon_url',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('og_image')->singleFile();
        $this->addMediaCollection('twitter_image')->singleFile();
        $this->addMediaCollection('favicon')->singleFile();
        $this->addMediaCollection('apple_touch_icon')->singleFile();
        $this->addMediaCollection('manifest_icon')->singleFile();
    }

    public function getOgImageUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl('og_image');
    }

    public function getTwitterImageUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl('twitter_image');
    }

    public function getFaviconUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl('favicon');
    }

    public function getAppleTouchIconUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl('apple_touch_icon');
    }

    public function getManifestIconUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl('manifest_icon');
    }

    protected function resolveMediaUrl(string $collection): ?string
    {
        $mediaUrl = $this->getFirstMediaUrl($collection);

        if (! empty($mediaUrl)) {
            return $mediaUrl;
        }

        $fallbackAttribute = $this->attributes[$collection] ?? null;

        if (empty($fallbackAttribute)) {
            return null;
        }

        if (str_starts_with($fallbackAttribute, 'http://') || str_starts_with($fallbackAttribute, 'https://')) {
            return $fallbackAttribute;
        }

        $baseUrl = rtrim(config('app.url'), '/');
        $path = ltrim($fallbackAttribute, '/');

        return "{$baseUrl}/{$path}";
    }
}


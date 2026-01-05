<?php

namespace App\Modules\SiteSeo\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteSeoStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Basic Meta Tags
            'meta_title' => 'nullable|string|max:255',
            'meta_author' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:500',
            'meta_robots' => 'nullable|string|max:100',
            'canonical_url' => 'nullable|url|max:500',
            
            // Open Graph Tags
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_type' => 'nullable|string|max:50',
            'og_url' => 'nullable|url|max:500',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            'og_image_alt' => 'nullable|string|max:255',
            'og_site_name' => 'nullable|string|max:255',
            'og_locale' => 'nullable|string|max:10',
            
            // Twitter Card Tags
            'twitter_card' => 'nullable|string|max:50',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string|max:500',
            'twitter_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            'twitter_site' => 'nullable|string|max:100',
            'twitter_creator' => 'nullable|string|max:100',
            
            // Favicon and Icons
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,webp,ico,svg|max:2048',
            'apple_touch_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            'manifest_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            
            // Additional Meta
            'theme_color' => 'nullable|string|max:20',
            'author' => 'nullable|string|max:255',
            'copyright' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:10',
            
            // Structured Data
            'schema_markup' => 'nullable|string',
            
            // Tracking Scripts
            'google_analytics' => 'nullable|string',
            'fb_pixel_id' => 'nullable|string',
            'additional_tracking_scripts' => 'nullable|string',
        ];
    }
}


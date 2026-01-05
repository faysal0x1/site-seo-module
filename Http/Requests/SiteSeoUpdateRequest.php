<?php

namespace App\Modules\SiteSeo\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteSeoUpdateRequest extends FormRequest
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
            'meta_title' => 'sometimes|nullable|string|max:255',
            'meta_author' => 'sometimes|nullable|string|max:255',
            'meta_keyword' => 'sometimes|nullable|string|max:500',
            'meta_description' => 'sometimes|nullable|string|max:500',
            'meta_robots' => 'sometimes|nullable|string|max:100',
            'canonical_url' => 'sometimes|nullable|url|max:500',
            
            // Open Graph Tags
            'og_title' => 'sometimes|nullable|string|max:255',
            'og_description' => 'sometimes|nullable|string|max:500',
            'og_type' => 'sometimes|nullable|string|max:50',
            'og_url' => 'sometimes|nullable|url|max:500',
            'og_image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            'og_image_alt' => 'sometimes|nullable|string|max:255',
            'og_site_name' => 'sometimes|nullable|string|max:255',
            'og_locale' => 'sometimes|nullable|string|max:10',
            
            // Twitter Card Tags
            'twitter_card' => 'sometimes|nullable|string|max:50',
            'twitter_title' => 'sometimes|nullable|string|max:255',
            'twitter_description' => 'sometimes|nullable|string|max:500',
            'twitter_image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            'twitter_site' => 'sometimes|nullable|string|max:100',
            'twitter_creator' => 'sometimes|nullable|string|max:100',
            
            // Favicon and Icons
            'favicon' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp,ico,svg|max:2048',
            'apple_touch_icon' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            'manifest_icon' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096',
            
            // Additional Meta
            'theme_color' => 'sometimes|nullable|string|max:20',
            'author' => 'sometimes|nullable|string|max:255',
            'copyright' => 'sometimes|nullable|string|max:255',
            'language' => 'sometimes|nullable|string|max:10',
            
            // Structured Data
            'schema_markup' => 'sometimes|nullable|string',
            
            // Tracking Scripts
            'google_analytics' => 'sometimes|nullable|string',
            'fb_pixel_id' => 'sometimes|nullable|string',
            'additional_tracking_scripts' => 'sometimes|nullable|string',
        ];
    }
}


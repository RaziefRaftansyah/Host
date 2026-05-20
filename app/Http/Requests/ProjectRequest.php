<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Allow authenticated dashboard users to submit project forms.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validate the project form fields, uploaded thumbnail, and gallery media.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:700'],
            'stack' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => ['image', 'max:4096'],
            'clear_gallery' => ['nullable', 'boolean'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'repository_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}

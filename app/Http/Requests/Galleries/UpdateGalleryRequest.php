<?php

namespace App\Http\Requests\Galleries;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'slide1' => 'nullable|array',
            'slide1.*.alt' => 'nullable|string|max:255',
            'slide1.*.sort_order' => 'nullable|integer|min:0',
            'slide1.*.image_file' => 'sometimes|nullable|file|max:2048',
            'slide2' => 'nullable|array',
            'slide2.*.alt' => 'nullable|string|max:255',
            'slide2.*.sort_order' => 'nullable|integer|min:0',
            'slide2.*.image_file' => 'sometimes|nullable|file|max:2048',
            'slide3' => 'nullable|array',
            'slide3.*.alt' => 'nullable|string|max:255',
            'slide3.*.sort_order' => 'nullable|integer|min:0',
            'slide3.*.image_file' => 'sometimes|nullable|file|max:2048',
        ];
    }
}
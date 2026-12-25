<?php

namespace App\Http\Requests\Blogs;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'blog_category_id' => 'nullable|exists:App\Models\BlogCategory,id',
            'short_desp' => 'required|string|max:500',
            'detail' => 'required|string',
            'feature_image' => 'sometimes|nullable|file|max:2048',
            'author' => 'nullable|string|max:150',
            'read_time' => 'nullable|string|max:50',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'published_at' => 'nullable|date',
        ];
    }
}
<?php

namespace App\Http\Requests\Events;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'desp' => 'nullable|string',
            'event_category_id' => 'nullable|exists:App\Models\EventCategory,id',
            'hero_image' => 'nullable|file|max:2048',
            'brochure' => 'nullable|file|max:5120',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable|string|max:100',
            'venue' => 'nullable|string|max:500',
            'currency' => 'nullable|string|max:10',
            'price' => 'nullable|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'is_free' => 'nullable|boolean',
            'duration' => 'nullable|string|max:100',
            'language' => 'nullable|string|max:100',
            'certificate' => 'nullable|string|max:200',
            'delivery_mode' => 'nullable|string|max:100',
            'about_event' => 'nullable|string',
            'who_should_attend' => 'nullable|array',
            'who_should_attend.*.icon' => 'nullable|string',
            'who_should_attend.*.title' => 'nullable|string|max:255',
            'who_should_attend.*.description' => 'nullable|string',
            'what_you_learn' => 'nullable|array',
            'what_you_learn.*' => 'nullable|string',
            'what_to_expect' => 'nullable|array',
            'what_to_expect.*' => 'nullable|string',
            'agenda' => 'nullable|array',
            'agenda.*.session' => 'nullable|string|max:255',
            'agenda.*.time' => 'nullable|string|max:100',
            'agenda.*.detail' => 'nullable|string',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'nullable|string|max:500',
            'faqs.*.answer' => 'nullable|string',
            // Speakers — array of objects
            'speakers' => 'nullable|array',
            'speakers.*.name' => 'nullable|string|max:255',
            'speakers.*.detail' => 'nullable|string',
            'speakers.*.linkedin' => 'nullable|url|max:500',
            'speakers.*.image_file' => 'nullable|file|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'register_link' => 'nullable|url|max:500',
        ];
    }
}
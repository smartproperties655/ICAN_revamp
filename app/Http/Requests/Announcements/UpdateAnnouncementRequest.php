<?php

namespace App\Http\Requests\Announcements;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'                   => 'required|string|max:255',
            'announcement_category_id'=> 'required|exists:App\Models\AnnouncementCategory,id',
            'description'             => 'required|string',
            'announcement_date'       => 'nullable|date',
            'cta_text'                => 'nullable|string|max:100',
            'cta_type'                => 'nullable|in:url,file',
            'cta_url'                 => 'nullable|url|max:500',
            'cta_file'                => 'sometimes|nullable|file|max:10240',
            'status'                  => 'nullable|boolean',
        ];
    }
}
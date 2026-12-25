<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $isSubMenu = $this->input('menu_type') === 'sub-menu';
        return [
            'parent_id'  => 'nullable',
            'name' => 'required|string',
            'method' => 'nullable|string',
            'icon' => 'required|string',
            'uri' => $isSubMenu ? 'nullable|string' : 'required|string',
            'slug' => $isSubMenu ? 'nullable|string' : 'required|string',
            'menu_type' => 'required|in:main-menu,sub-menu',
            'sort' => 'required|integer',
            'visibility' => 'required|string',
            'status' => 'nullable',
        ];
    }
}

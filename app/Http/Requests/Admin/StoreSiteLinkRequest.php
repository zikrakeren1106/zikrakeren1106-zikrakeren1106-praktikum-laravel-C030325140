<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;

class StoreSiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', SiteLink::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:2048'],
            'category' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}

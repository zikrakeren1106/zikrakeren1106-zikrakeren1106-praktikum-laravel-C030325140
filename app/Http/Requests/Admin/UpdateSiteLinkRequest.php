<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        $siteLink = $this->route('siteLink');

        return $siteLink instanceof SiteLink
            && ($this->user()?->can('update', $siteLink) ?? false);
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

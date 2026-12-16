<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Post::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $slugInput = trim((string) $this->input('slug'));

                if ($slugInput === '') {
                    return;
                }

                $slug = Str::slug($slugInput);

                if ($slug === '') {
                    $validator->errors()->add('slug', 'Slug tidak valid.');

                    return;
                }

                if (SlugGenerator::exists(Post::class, $slug)) {
                    $validator->errors()->add('slug', 'Slug sudah digunakan.');
                }
            },
        ];
    }
}

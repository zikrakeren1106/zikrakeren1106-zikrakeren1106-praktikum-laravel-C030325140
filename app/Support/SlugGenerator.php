<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Generate a unique slug for the given model class.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(
        string $modelClass,
        string $source,
        ?int $ignoreId = null,
        string $column = 'slug',
        string $key = 'id',
    ): string {
        $base = Str::slug($source);

        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $suffix = 2;

        while ($modelClass::query()
            ->where($column, $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where($key, '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Determine whether a slug is already used for the given model class.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function exists(
        string $modelClass,
        string $slug,
        ?int $ignoreId = null,
        string $column = 'slug',
        string $key = 'id',
    ): bool {
        return $modelClass::query()
            ->where($column, $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where($key, '!=', $ignoreId))
            ->exists();
    }
}

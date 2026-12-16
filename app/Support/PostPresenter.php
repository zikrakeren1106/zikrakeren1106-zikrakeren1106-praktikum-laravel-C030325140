<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Str;

class PostPresenter
{
    /**
     * Build the array expected by public news cards.
     *
     * @return array<string, mixed>
     */
    public static function card(Post $post): array
    {
        $category = filled($post->category)
            ? $post->category
            : ($post->type === Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Umum');

        $excerpt = filled($post->excerpt)
            ? $post->excerpt
            : Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $post->content))), 160);

        return [
            'slug' => $post->slug,
            'category' => $category,
            'date_short' => DateFormat::short($post->published_at),
            'title' => $post->title,
            'excerpt' => $excerpt,
            'image' => self::imageUrl($post),
            'image_alt' => $post->title,
        ];
    }

    /**
     * Build the array expected by the public news detail page.
     *
     * @return array<string, mixed>
     */
    public static function detail(Post $post): array
    {
        $category = filled($post->category)
            ? $post->category
            : ($post->type === Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Umum');

        return array_merge(self::card($post), [
            'date_long' => DateFormat::long($post->published_at),
            'author' => $post->author?->name ?? 'Humas Politeknik Negeri Banjarmasin',
            'views' => number_format((int) $post->views, 0, ',', '.'),
            'caption' => null,
            'content' => self::contentBlocks((string) $post->content),
            'topics' => [$category],
        ]);
    }

    /**
     * Convert plain text content into paragraph and quote blocks.
     *
     * @return array<int, array{type: string, text: string}>
     */
    public static function contentBlocks(string $content): array
    {
        $normalized = trim(str_replace(["\r\n", "\r"], "\n", $content));

        if ($normalized === '') {
            return [];
        }

        $chunks = preg_split('/\n\s*\n/', $normalized) ?: [];
        $blocks = [];

        foreach ($chunks as $chunk) {
            $chunk = trim($chunk);

            if ($chunk === '') {
                continue;
            }

            if (Str::startsWith($chunk, '>')) {
                $lines = explode("\n", $chunk);
                $lines = array_map(
                    fn (string $line) => trim(preg_replace('/^\s*>\s?/', '', $line) ?? $line),
                    $lines,
                );

                $blocks[] = [
                    'type' => 'quote',
                    'text' => trim(implode(' ', array_filter($lines, fn (string $line) => $line !== ''))),
                ];

                continue;
            }

            $blocks[] = [
                'type' => 'paragraph',
                'text' => trim(preg_replace('/\s*\n\s*/', ' ', $chunk) ?? $chunk),
            ];
        }

        return $blocks;
    }

    public static function imageUrl(Post $post): string
    {
        if (filled($post->image)) {
            return MediaStorage::url($post->image);
        }

        return asset('images/hero_campus.jpg');
    }
}

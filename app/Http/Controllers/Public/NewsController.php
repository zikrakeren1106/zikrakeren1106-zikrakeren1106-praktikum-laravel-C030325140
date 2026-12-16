<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\PostPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $query = Post::query()
            ->news()
            ->published()
            ->when($search !== '', function ($query) use ($search): void {
                $term = "%{$search}%";
                $query->where(function ($query) use ($term): void {
                    $query->whereLike('title', $term)
                        ->orWhereLike('slug', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('content', $term);
                });
            })
            ->when($category !== '' && $category !== 'all', function ($query) use ($category): void {
                $query->where('category', $category);
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $articles = $query->paginate(6)->withQueryString();
        $articles->through(fn (Post $post) => PostPresenter::card($post));

        $categories = Post::query()
            ->news()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        return view('pages.news.index', [
            'header' => [
                'eyebrow' => 'Kabar Kampus',
                'title' => 'Berita & Siaran Pers Poliban',
                'subtitle' => 'Liputan resmi kegiatan akademik, kerja sama industri, riset terapan, dan prestasi mahasiswa Politeknik Negeri Banjarmasin.',
            ],
            'articles' => $articles,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->news()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->news()
            ->published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (Post $item) => PostPresenter::card($item))
            ->all();

        return view('pages.news.show', [
            'article' => PostPresenter::detail($post),
            'related' => $related,
            'summary' => [
                'title' => 'Informasi SPMB 2026',
                'description' => 'Pendaftaran jalur Seleksi Nasional Berbasis Prestasi dan Ujian Mandiri Poliban dibuka mulai Januari 2027.',
            ],
        ]);
    }
}

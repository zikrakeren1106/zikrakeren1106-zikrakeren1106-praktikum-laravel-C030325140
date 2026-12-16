<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

abstract class PostController extends Controller
{
    protected string $type;

    protected string $routePrefix;

    protected string $label;

    protected string $defaultCategory;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->where('type', $this->type)
            ->when($search !== '', function ($query) use ($search): void {
                $term = "%{$search}%";
                $query->where(function ($query) use ($term): void {
                    $query->whereLike('title', $term)
                        ->orWhereLike('slug', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('category', $term);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'search' => $search,
            'routePrefix' => $this->routePrefix,
            'label' => $this->label,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view('admin.posts.create', [
            'post' => new Post([
                'category' => $this->defaultCategory,
                'published_at' => now(),
            ]),
            'routePrefix' => $this->routePrefix,
            'label' => $this->label,
            'defaultCategory' => $this->defaultCategory,
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $validated = $request->validated();
        $slugInput = trim((string) ($validated['slug'] ?? ''));

        $data = [
            'user_id' => $request->user()->id,
            'type' => $this->type,
            'category' => filled($validated['category'] ?? null)
                ? $validated['category']
                : $this->defaultCategory,
            'title' => $validated['title'],
            'slug' => $slugInput !== ''
                ? Str::slug($slugInput)
                : SlugGenerator::unique(Post::class, $validated['title']),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'published_at' => $validated['published_at'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = MediaStorage::store($request->file('image'), 'posts');
        }

        Post::query()->create($data);

        return redirect()
            ->route($this->routePrefix.'.index')
            ->with('success', $this->label.' berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        $this->ensureType($post);
        Gate::authorize('update', $post);

        return view('admin.posts.edit', [
            'post' => $post,
            'routePrefix' => $this->routePrefix,
            'label' => $this->label,
            'defaultCategory' => $this->defaultCategory,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->ensureType($post);
        Gate::authorize('update', $post);

        $validated = $request->validated();
        $slugInput = trim((string) ($validated['slug'] ?? ''));

        $data = [
            'category' => filled($validated['category'] ?? null)
                ? $validated['category']
                : $this->defaultCategory,
            'title' => $validated['title'],
            'slug' => $slugInput !== '' ? Str::slug($slugInput) : $post->slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'published_at' => $validated['published_at'] ?? null,
        ];

        if ($request->hasFile('image')) {
            MediaStorage::delete($post->image);
            $data['image'] = MediaStorage::store($request->file('image'), 'posts');
        }

        $post->update($data);

        return redirect()
            ->route($this->routePrefix.'.index')
            ->with('success', $this->label.' berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->ensureType($post);
        Gate::authorize('delete', $post);

        MediaStorage::delete($post->image);
        $post->delete();

        return redirect()
            ->route($this->routePrefix.'.index')
            ->with('success', $this->label.' berhasil dihapus.');
    }

    private function ensureType(Post $post): void
    {
        abort_unless($post->type === $this->type, 404);
    }
}

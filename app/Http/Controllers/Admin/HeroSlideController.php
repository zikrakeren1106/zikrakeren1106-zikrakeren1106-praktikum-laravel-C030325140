<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeroSlideRequest;
use App\Http\Requests\Admin\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', HeroSlide::class);

        $search = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = "%{$search}%";
                $query->where(function ($query) use ($term): void {
                    $query->whereLike('title', $term)
                        ->orWhereLike('badge', $term)
                        ->orWhereLike('description', $term);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', HeroSlide::class);

        return view('admin.hero-slides.create', [
            'slide' => new HeroSlide(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        Gate::authorize('create', HeroSlide::class);

        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = MediaStorage::store($request->file('image'), 'hero-slides');
        }

        HeroSlide::query()->create($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slider berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        Gate::authorize('update', $heroSlide);

        return view('admin.hero-slides.edit', [
            'slide' => $heroSlide,
        ]);
    }

    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('update', $heroSlide);

        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            MediaStorage::delete($heroSlide->image);
            $data['image'] = MediaStorage::store($request->file('image'), 'hero-slides');
        }

        $heroSlide->update($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slider berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('delete', $heroSlide);

        MediaStorage::delete($heroSlide->image);
        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slider berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Request $request): array
    {
        $validated = $request->validated();

        return [
            'badge' => $validated['badge'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image_alt' => $validated['image_alt'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}

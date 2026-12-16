<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use App\Models\Testimonial;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Testimonial::class);

        $search = trim((string) $request->query('q', ''));

        $testimonials = Testimonial::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = "%{$search}%";
                $query->where(function ($query) use ($term): void {
                    $query->whereLike('name', $term)
                        ->orWhereLike('role', $term)
                        ->orWhereLike('quote', $term);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Testimonial::class);

        return view('admin.testimonials.create', [
            'testimonial' => new Testimonial(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        Gate::authorize('create', Testimonial::class);

        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = MediaStorage::store($request->file('image'), 'testimonials');
        }

        Testimonial::query()->create($data);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        Gate::authorize('update', $testimonial);

        return view('admin.testimonials.edit', [
            'testimonial' => $testimonial,
        ]);
    }

    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('update', $testimonial);

        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            MediaStorage::delete($testimonial->image);
            $data['image'] = MediaStorage::store($request->file('image'), 'testimonials');
        }

        $testimonial->update($data);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('delete', $testimonial);

        MediaStorage::delete($testimonial->image);
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Request $request): array
    {
        $validated = $request->validated();

        return [
            'quote' => $validated['quote'],
            'name' => $validated['name'],
            'role' => $validated['role'] ?? null,
            'image_alt' => $validated['image_alt'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}

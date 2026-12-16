<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use App\Support\MediaStorage;
use App\Support\TextList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);

        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = "%{$search}%";
                $query->where(function ($query) use ($term): void {
                    $query->whereLike('name', $term)
                        ->orWhereLike('category', $term)
                        ->orWhereLike('description', $term);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Facility::class);

        return view('admin.facilities.create', [
            'facility' => new Facility(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        Gate::authorize('create', Facility::class);

        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = MediaStorage::store($request->file('image'), 'facilities');
        }

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        Gate::authorize('update', $facility);

        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        Gate::authorize('update', $facility);

        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            MediaStorage::delete($facility->image);
            $data['image'] = MediaStorage::store($request->file('image'), 'facilities');
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility);

        MediaStorage::delete($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Request $request): array
    {
        $validated = $request->validated();

        return [
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'points' => TextList::parse($validated['points'] ?? null),
            'icon' => $validated['icon'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}

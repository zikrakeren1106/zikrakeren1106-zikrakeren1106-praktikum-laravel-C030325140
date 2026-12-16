<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSiteLinkRequest;
use App\Http\Requests\Admin\UpdateSiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SiteLink::class);

        $search = trim((string) $request->query('q', ''));

        $links = SiteLink::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = "%{$search}%";
                $query->where(function ($query) use ($term): void {
                    $query->whereLike('label', $term)
                        ->orWhereLike('url', $term)
                        ->orWhereLike('category', $term);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', SiteLink::class);

        return view('admin.site-links.create', [
            'link' => new SiteLink(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(StoreSiteLinkRequest $request): RedirectResponse
    {
        Gate::authorize('create', SiteLink::class);

        SiteLink::query()->create($this->payload($request));

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        Gate::authorize('update', $siteLink);

        return view('admin.site-links.edit', [
            'link' => $siteLink,
        ]);
    }

    public function update(UpdateSiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        Gate::authorize('update', $siteLink);

        $siteLink->update($this->payload($request));

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        Gate::authorize('delete', $siteLink);

        $siteLink->delete();

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Request $request): array
    {
        $validated = $request->validated();

        return [
            'label' => $validated['label'],
            'url' => $validated['url'],
            'category' => $validated['category'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}

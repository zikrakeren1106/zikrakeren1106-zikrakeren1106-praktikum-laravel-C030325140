<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateVisionMissionRequest;
use App\Models\Page;
use App\Support\TextList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VisionMissionController extends Controller
{
    public function edit(): View
    {
        $page = Page::query()->where('slug', 'visi-misi')->first();
        $this->authorizePage($page);

        $data = $page?->data ?? [];
        $missions = $data['missions'] ?? [];

        return view('admin.pages.vision-mission', [
            'vision' => [
                'eyebrow' => $data['eyebrow'] ?? 'Arah Institusi',
                'heading' => $data['heading'] ?? $page?->title ?? 'Visi & Misi',
                'content' => $page?->content ?? '',
                'missions_text' => implode("\n", $missions),
                'is_published' => $page?->is_published ?? true,
            ],
        ]);
    }

    public function update(UpdateVisionMissionRequest $request): RedirectResponse
    {
        $page = Page::query()->where('slug', 'visi-misi')->first() ?? new Page(['slug' => 'visi-misi']);
        $this->authorizePage($page->exists ? $page : null);

        $validated = $request->validated();
        $currentData = $page->data ?? [];

        $page->fill([
            'slug' => 'visi-misi',
            'title' => $validated['heading'],
            'content' => $validated['content'],
            'data' => array_merge($currentData, [
                'eyebrow' => $validated['eyebrow'] ?? null,
                'heading' => $validated['heading'],
                'missions' => TextList::parse($validated['missions'] ?? null),
            ]),
            'is_published' => $request->boolean('is_published'),
        ]);
        $page->save();

        return redirect()
            ->route('admin.vision-mission.edit')
            ->with('success', 'Visi & misi berhasil disimpan.');
    }

    private function authorizePage(?Page $page): void
    {
        if ($page !== null) {
            Gate::authorize('update', $page);

            return;
        }

        Gate::authorize('create', Page::class);
    }
}

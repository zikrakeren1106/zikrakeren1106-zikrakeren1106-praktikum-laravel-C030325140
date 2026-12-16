<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSambutanRequest;
use App\Models\Page;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SambutanController extends Controller
{
    public function edit(): View
    {
        $page = Page::query()->where('slug', 'sambutan')->first();
        $this->authorizePage($page);

        $data = $page?->data ?? [];

        return view('admin.pages.sambutan', [
            'sambutan' => [
                'eyebrow' => $data['eyebrow'] ?? 'Pimpinan Institusi',
                'heading' => $data['heading'] ?? $page?->title ?? 'Sambutan Direktur',
                'name' => $data['name'] ?? '',
                'role' => $data['role'] ?? '',
                'nip' => $data['nip'] ?? '',
                'content' => $page?->content ?? '',
                'image' => $page?->image,
                'image_url' => MediaStorage::url($page?->image),
                'is_published' => $page?->is_published ?? true,
            ],
        ]);
    }

    public function update(UpdateSambutanRequest $request): RedirectResponse
    {
        $page = Page::query()->where('slug', 'sambutan')->first() ?? new Page(['slug' => 'sambutan']);
        $this->authorizePage($page->exists ? $page : null);

        $validated = $request->validated();
        $currentData = $page->data ?? [];

        $data = array_merge($currentData, [
            'eyebrow' => $validated['eyebrow'] ?? null,
            'heading' => $validated['heading'],
            'name' => $validated['name'],
            'role' => $validated['role'] ?? null,
            'nip' => $validated['nip'] ?? null,
        ]);

        if ($request->hasFile('image')) {
            MediaStorage::delete($page->image);
            $page->image = MediaStorage::store($request->file('image'), 'pages');
        }

        $page->fill([
            'slug' => 'sambutan',
            'title' => $validated['heading'],
            'content' => $validated['content'],
            'data' => $data,
            'is_published' => $request->boolean('is_published'),
        ]);
        $page->save();

        return redirect()
            ->route('admin.sambutan.edit')
            ->with('success', 'Sambutan berhasil disimpan.');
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

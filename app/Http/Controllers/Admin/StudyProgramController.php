<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);

        $search = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = "%{$search}%";
                $query->where(function ($query) use ($term): void {
                    $query->whereLike('code', $term)
                        ->orWhereLike('name', $term)
                        ->orWhereLike('department', $term);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', StudyProgram::class);

        return view('admin.study-programs.create', [
            'program' => new StudyProgram(['degree' => 'D3', 'sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        Gate::authorize('create', StudyProgram::class);

        StudyProgram::query()->create($this->payload($request));

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        Gate::authorize('update', $studyProgram);

        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
        ]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('update', $studyProgram);

        $studyProgram->update($this->payload($request));

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('delete', $studyProgram);

        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Request $request): array
    {
        $validated = $request->validated();

        return [
            'code' => $validated['code'],
            'name' => $validated['name'],
            'degree' => $validated['degree'],
            'department' => $validated['department'],
            'accreditation' => $validated['accreditation'] ?? null,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\StudyProgram;
use App\Support\MediaStorage;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __invoke(): View
    {
        $collection = Facility::query()->active()->ordered()->get();
        $first = $collection->first();

        $facilities = $collection
            ->map(fn (Facility $facility) => [
                'name' => $facility->name,
                'category' => filled($facility->category) ? $facility->category : 'Fasilitas',
                'icon' => filled($facility->icon) ? $facility->icon : 'apartment',
                'description' => $facility->description ?? '',
                'points' => is_array($facility->points) ? $facility->points : [],
                'image' => filled($facility->image)
                    ? MediaStorage::url($facility->image)
                    : asset('images/facility_workshop.jpg'),
            ])
            ->values()
            ->all();

        $programCount = StudyProgram::query()->active()->count();
        $categoryCount = $collection->pluck('category')->filter()->unique()->count();
        $pointCount = $collection->sum(fn (Facility $facility) => is_array($facility->points) ? count($facility->points) : 0);

        return view('pages.facilities', [
            'header' => [
                'eyebrow' => 'Sarana & Prasarana',
                'title' => 'Fasilitas Kampus',
                'subtitle' => 'Sarana pembelajaran dan praktik yang dirancang menyerupai lingkungan kerja industri untuk mendukung kompetensi mahasiswa.',
            ],
            'featured' => [
                'eyebrow' => 'Fasilitas Unggulan',
                'title' => $first?->name ?? 'Fasilitas Kampus',
                'description' => $first?->description ?? '',
                'image' => filled($first?->image)
                    ? MediaStorage::url($first->image)
                    : asset('images/facility_workshop.jpg'),
                'image_alt' => $first?->name ?? 'Fasilitas Praktik Politeknik Negeri Banjarmasin',
                'points' => is_array($first?->points) ? $first->points : [],
            ],
            'stats' => [
                ['value' => (string) $collection->count(), 'label' => 'Fasilitas Aktif'],
                ['value' => (string) $categoryCount, 'label' => 'Kategori Fasilitas'],
                ['value' => (string) $pointCount, 'label' => 'Poin Fasilitas'],
                ['value' => (string) $programCount, 'label' => 'Program Studi Aktif'],
            ],
            'facilities' => $facilities,
        ]);
    }
}

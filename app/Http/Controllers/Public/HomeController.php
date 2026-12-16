<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\DateFormat;
use App\Support\MediaStorage;
use App\Support\PostPresenter;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'heroSlides' => $this->heroSlides(),
            'stats' => $this->stats(),
            'welcome' => $this->welcome(),
            'latestNews' => $this->latestNews(),
            'announcements' => $this->announcements(),
            'departments' => $this->departments(),
            'facilityHighlight' => $this->facilityHighlight(),
            'testimonial' => $this->testimonial(),
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function heroSlides(): array
    {
        return HeroSlide::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'badge' => $slide->badge ?? '',
                'title' => $slide->title,
                'description' => $slide->description ?? '',
                'image' => filled($slide->image)
                    ? MediaStorage::url($slide->image)
                    : asset('images/hero_campus.jpg'),
                'image_alt' => filled($slide->image_alt) ? $slide->image_alt : $slide->title,
            ])
            ->all();
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function stats(): array
    {
        $profile = Page::query()->where('slug', 'profil-institusi')->first();
        $stats = $profile?->data['stats'] ?? [];

        return collect($stats)
            ->filter(fn ($stat) => is_array($stat) && isset($stat['value'], $stat['label']))
            ->map(fn (array $stat) => [
                'value' => (string) $stat['value'],
                'label' => (string) $stat['label'],
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function welcome(): array
    {
        $page = Page::query()
            ->where('slug', 'sambutan')
            ->where('is_published', true)
            ->first();
        $data = $page?->data ?? [];
        $paragraphs = $this->paragraphs($page?->content);

        return [
            'eyebrow' => $data['eyebrow'] ?? 'Pimpinan Institusi',
            'title' => $data['heading'] ?? $page?->title ?? 'Sambutan Direktur',
            'paragraphs' => $paragraphs,
            'name' => $data['name'] ?? '',
            'role' => $data['role'] ?? '',
            'nip' => $data['nip'] ?? '',
            'image' => filled($page?->image)
                ? MediaStorage::url($page->image)
                : asset('images/director_portrait.jpg'),
            'image_alt' => $data['name'] ?? 'Pimpinan Politeknik Negeri Banjarmasin',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function latestNews(): array
    {
        return Post::query()
            ->news()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(2)
            ->get()
            ->map(fn (Post $post) => PostPresenter::card($post))
            ->all();
    }

    /**
     * @return array<int, array{date: string, title: string, slug: string}>
     */
    private function announcements(): array
    {
        return Post::query()
            ->announcements()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->map(fn (Post $post) => [
                'date' => DateFormat::short($post->published_at),
                'title' => $post->title,
                'slug' => $post->slug,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function departments(): array
    {
        return StudyProgram::query()
            ->active()
            ->ordered()
            ->get()
            ->groupBy('department')
            ->map(function ($programs, string $department): array {
                $first = $programs->first();

                return [
                    'name' => $department,
                    'icon' => filled($first->icon) ? $first->icon : 'school',
                    'accreditation' => filled($first->accreditation) ? $first->accreditation : '-',
                    'description' => $programs
                        ->map(fn (StudyProgram $program) => trim($program->degree.' '.$program->name))
                        ->implode(', '),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function facilityHighlight(): array
    {
        $facilities = Facility::query()->active()->ordered()->limit(3)->get();
        $first = $facilities->first();

        return [
            'eyebrow' => 'Sarana & Prasarana',
            'title' => 'Fasilitas Praktik Berstandar Industri',
            'image' => filled($first?->image)
                ? MediaStorage::url($first->image)
                : asset('images/facility_workshop.jpg'),
            'image_alt' => $first?->name ?? 'Fasilitas Praktik Politeknik Negeri Banjarmasin',
            'items' => $facilities
                ->map(fn (Facility $facility) => [
                    'icon' => filled($facility->icon) ? $facility->icon : 'apartment',
                    'title' => $facility->name,
                    'subtitle' => $facility->category ?? '',
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function testimonial(): array
    {
        $testimonial = Testimonial::query()->active()->ordered()->first();

        return [
            'eyebrow' => 'Suara Alumni & Mitra',
            'title' => 'Testimoni Lulusan',
            'quote' => $testimonial?->quote ?? '',
            'name' => $testimonial?->name ?? '',
            'role' => $testimonial?->role ?? '',
            'image' => filled($testimonial?->image)
                ? MediaStorage::url($testimonial->image)
                : asset('images/alumni_portrait.jpg'),
            'image_alt' => filled($testimonial?->image_alt)
                ? $testimonial->image_alt
                : ($testimonial?->name ?? 'Alumni Politeknik Negeri Banjarmasin'),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function paragraphs(?string $content): array
    {
        if (blank($content)) {
            return [];
        }

        $normalized = trim(str_replace(["\r\n", "\r"], "\n", $content));
        $chunks = preg_split('/\n\s*\n/', $normalized) ?: [];

        return collect($chunks)
            ->map(fn (string $chunk) => trim($chunk))
            ->filter(fn (string $chunk) => $chunk !== '')
            ->values()
            ->all();
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\MediaStorage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.profile', [
            'profile' => $this->profile(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function profile(): array
    {
        $institution = Page::query()
            ->where('slug', 'profil-institusi')
            ->where('is_published', true)
            ->first();
        $visionPage = Page::query()
            ->where('slug', 'visi-misi')
            ->where('is_published', true)
            ->first();
        $sambutan = Page::query()
            ->where('slug', 'sambutan')
            ->where('is_published', true)
            ->first();

        $institutionData = $institution?->data ?? [];
        $visionData = $visionPage?->data ?? [];
        $sambutanData = $sambutan?->data ?? [];

        $aboutParagraphs = $institutionData['paragraphs'] ?? [];
        if (! is_array($aboutParagraphs)) {
            $aboutParagraphs = [];
        }

        return [
            'eyebrow' => 'Profil Institusi',
            'title' => $institution?->title ?? 'Politeknik Negeri Banjarmasin',
            'subtitle' => $institution?->content
                ?? 'Mengenal perguruan tinggi vokasi negeri di Kalimantan Selatan yang berkomitmen mencetak lulusan kompeten, berintegritas, dan adaptif terhadap perkembangan industri.',
            'about' => [
                'eyebrow' => $institutionData['eyebrow'] ?? 'Tentang Poliban',
                'heading' => $institutionData['heading'] ?? $institution?->title ?? 'Kampus Vokasi Unggul & Berdaya Saing',
                'paragraphs' => array_values(array_filter($aboutParagraphs, fn ($paragraph) => is_string($paragraph))),
                'image' => filled($institution?->image)
                    ? MediaStorage::url($institution->image)
                    : asset('images/hero_campus.jpg'),
                'image_alt' => $institution?->title ?? 'Gedung Utama Politeknik Negeri Banjarmasin',
                'identity' => is_array($institutionData['identity'] ?? null) ? $institutionData['identity'] : [],
            ],
            'vision' => [
                'eyebrow' => $visionData['eyebrow'] ?? 'Arah Institusi',
                'heading' => $visionData['heading'] ?? $visionPage?->title ?? 'Visi & Misi',
                'vision' => $visionPage?->content ?? '',
                'missions' => is_array($visionData['missions'] ?? null) ? $visionData['missions'] : [],
            ],
            'stats' => is_array($institutionData['stats'] ?? null) ? $institutionData['stats'] : [],
            'director' => [
                'eyebrow' => $sambutanData['eyebrow'] ?? 'Pimpinan Institusi',
                'heading' => $sambutanData['heading'] ?? $sambutan?->title ?? 'Sambutan Direktur',
                'quote' => $sambutan?->content ?? '',
                'name' => $sambutanData['name'] ?? '',
                'role' => $sambutanData['role'] ?? '',
                'nip' => $sambutanData['nip'] ?? '',
                'image' => filled($sambutan?->image)
                    ? MediaStorage::url($sambutan->image)
                    : asset('images/director_portrait.jpg'),
                'image_alt' => $sambutanData['name'] ?? 'Direktur Politeknik Negeri Banjarmasin',
            ],
        ];
    }
}

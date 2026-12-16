<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed the home hero slides.
     */
    public function run(): void
    {
        $slides = [
            [
                'badge' => 'Penerimaan Mahasiswa Baru 2026',
                'title' => 'Membangun Talenta Vokasi Siap Industri di Kalimantan',
                'description' => 'Politeknik Negeri Banjarmasin menyelenggarakan pendidikan tinggi vokasi D3 dan Sarjana Terapan dengan kurikulum berbasis proyek serta kemitraan industri nasional.',
                'image' => 'images/hero_campus.jpg',
                'image_alt' => 'Gedung Utama Politeknik Negeri Banjarmasin',
                'sort_order' => 1,
            ],
            [
                'badge' => 'Fasilitas Riset & Praktik',
                'title' => 'Laboratorium Terpadu Berstandar Sertifikasi Nasional',
                'description' => 'Dukungan 38 laboratorium dan bengkel rekayasa modern memastikan setiap mahasiswa menguasai keterampilan teknis sebelum memasuki dunia kerja.',
                'image' => 'images/facility_workshop.jpg',
                'image_alt' => 'Bengkel Praktik dan Laboratorium Poliban',
                'sort_order' => 2,
            ],
            [
                'badge' => 'Wisuda & Serapan Lulusan',
                'title' => '91% Lulusan Terserap di Dunia Usaha dan Industri',
                'description' => 'Kolaborasi aktif bersama ratusan mitra industri pertambangan, konstruksi, perbankan, dan teknologi informasi mempercepat karier lulusan Poliban.',
                'image' => 'images/news_graduation.jpg',
                'image_alt' => 'Wisuda Politeknik Negeri Banjarmasin',
                'sort_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                array_merge($slide, ['is_active' => true]),
            );
        }
    }
}

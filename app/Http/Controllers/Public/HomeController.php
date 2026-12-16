<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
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

    private function heroSlides(): array
    {
        return [
            [
                'badge' => 'Penerimaan Mahasiswa Baru 2026',
                'title' => 'Membangun Talenta Vokasi Siap Industri di Kalimantan',
                'description' => 'Politeknik Negeri Banjarmasin menyelenggarakan pendidikan tinggi vokasi D3 dan Sarjana Terapan dengan kurikulum berbasis proyek serta kemitraan industri nasional.',
                'image' => 'images/hero_campus.jpg',
                'image_alt' => 'Gedung Utama Politeknik Negeri Banjarmasin',
            ],
            [
                'badge' => 'Fasilitas Riset & Praktik',
                'title' => 'Laboratorium Terpadu Berstandar Sertifikasi Nasional',
                'description' => 'Dukungan 38 laboratorium dan bengkel rekayasa modern memastikan setiap mahasiswa menguasai keterampilan teknis sebelum memasuki dunia kerja.',
                'image' => 'images/facility_workshop.jpg',
                'image_alt' => 'Bengkel Praktik dan Laboratorium Poliban',
            ],
            [
                'badge' => 'Wisuda & Serapan Lulusan',
                'title' => '91% Lulusan Terserap di Dunia Usaha dan Industri',
                'description' => 'Kolaborasi aktif bersama ratusan mitra industri pertambangan, konstruksi, perbankan, dan teknologi informasi mempercepat karier lulusan Poliban.',
                'image' => 'images/news_graduation.jpg',
                'image_alt' => 'Wisuda Politeknik Negeri Banjarmasin',
            ],
        ];
    }

    private function stats(): array
    {
        return [
            ['value' => '5.480', 'label' => 'Mahasiswa Aktif'],
            ['value' => '24', 'label' => 'Program Studi Vokasi'],
            ['value' => '142', 'label' => 'Mitra Industri Aktif'],
            ['value' => '91%', 'label' => 'Serapan Lulusan 6 Bulan'],
        ];
    }

    private function welcome(): array
    {
        return [
            'eyebrow' => 'Sambutan Pimpinan',
            'title' => 'Transformasi Pendidikan Vokasi Menuju Kemandirian Industri Daerah',
            'paragraphs' => [
                'Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi negeri vokasi terkemuka di Kalimantan Selatan, kami berkomitmen mencetak lulusan yang kompeten secara teknis, berintegritas, dan adaptif terhadap perkembangan teknologi industri 4.0.',
                'Melalui penguatan teaching factory, sertifikasi kompetensi berstandar BNSP, serta kolaborasi riset terapan bersama sektor pertambangan, infrastruktur, dan ekonomi digital, Poliban terus memperluas kontribusi nyata bagi pembangunan daerah dan nasional.',
            ],
            'name' => 'Joni Riadi, S.S.T., M.T.',
            'role' => 'Direktur Politeknik Negeri Banjarmasin',
            'nip' => 'NIP. 19740812 200112 1 002',
            'image' => 'images/director_portrait.jpg',
            'image_alt' => 'Direktur Politeknik Negeri Banjarmasin',
        ];
    }

    private function latestNews(): array
    {
        return [
            [
                'slug' => 'poliban-resmikan-gedung-laboratorium-terpadu-dan-smart-classroom',
                'category' => 'Akademik',
                'date_short' => '15 Des 2026',
                'title' => 'Poliban Resmikan Gedung Laboratorium Terpadu dan Smart Classroom',
                'excerpt' => 'Fasilitas baru dilengkapi perangkat otomasi industri dan jaringan komputasi berkecepatan tinggi untuk mendukung praktikum mahasiswa.',
                'image' => 'images/news_lab.jpg',
                'image_alt' => 'Mahasiswa di Laboratorium Terpadu Poliban',
            ],
            [
                'slug' => 'sinergi-vokasi-poliban-teken-mou-dengan-12-perusahaan-pertambangan-kalsel',
                'category' => 'Kerja Sama',
                'date_short' => '12 Des 2026',
                'title' => 'Sinergi Vokasi: Poliban Teken MoU dengan 12 Perusahaan Pertambangan Kalsel',
                'excerpt' => 'Program magang bersertifikat dan penyelarasan kurikulum alat berat resmi diperluas mulai semester genap mendatang.',
                'image' => 'images/news_industry.jpg',
                'image_alt' => 'Penandatanganan Kerja Sama Industri',
            ],
        ];
    }

    private function announcements(): array
    {
        $defaultArticleSlug = 'poliban-resmikan-gedung-laboratorium-terpadu-dan-smart-classroom';

        return [
            [
                'date' => '14 Des 2026',
                'title' => 'Jadwal Registrasi Ulang Mahasiswa Semester Genap 2026/2027',
                'slug' => $defaultArticleSlug,
            ],
            [
                'date' => '11 Des 2026',
                'title' => 'Pembukaan Pendaftaran Wisuda Ke-37 Politeknik Negeri Banjarmasin',
                'slug' => $defaultArticleSlug,
            ],
            [
                'date' => '08 Des 2026',
                'title' => 'Pengumuman Penerima Beasiswa KIP-Kuliah & Prestasi Tahun 2026',
                'slug' => $defaultArticleSlug,
            ],
            [
                'date' => '03 Des 2026',
                'title' => 'Kalender Akademik & Jadwal Ujian Akhir Semester Ganjil',
                'slug' => $defaultArticleSlug,
            ],
        ];
    }

    private function departments(): array
    {
        return [
            [
                'name' => 'Teknik Elektro & Informatika',
                'icon' => 'memory',
                'accreditation' => 'Unggul',
                'description' => 'D3 Teknik Informatika, D3 Teknik Listrik, D3 Teknik Elektronika, dan D4 Sistem Informasi Kota Cerdas.',
            ],
            [
                'name' => 'Teknik Mesin',
                'icon' => 'precision_manufacturing',
                'accreditation' => 'Baik Sekali',
                'description' => 'D3 Teknik Mesin, D3 Teknik Alat Berat, dan D4 Teknologi Rekayasa Otomotif berbasis sertifikasi industri.',
            ],
            [
                'name' => 'Teknik Sipil & Kebumian',
                'icon' => 'engineering',
                'accreditation' => 'Unggul',
                'description' => 'D3 Teknik Sipil, D3 Teknik Pertambangan, serta D4 Teknologi Rekayasa Konstruksi Jalan dan Jembatan.',
            ],
        ];
    }

    private function facilityHighlight(): array
    {
        return [
            'eyebrow' => 'Sarana & Prasarana',
            'title' => 'Fasilitas Praktik Berstandar Industri',
            'image' => 'images/facility_workshop.jpg',
            'image_alt' => 'Bengkel Praktik dan Laboratorium Poliban',
            'items' => [
                [
                    'icon' => 'biotech',
                    'title' => '38 Laboratorium',
                    'subtitle' => 'Terakreditasi LSP-P1',
                ],
                [
                    'icon' => 'local_library',
                    'title' => 'Perpustakaan Digital',
                    'subtitle' => 'Akses jurnal nasional',
                ],
                [
                    'icon' => 'business_center',
                    'title' => 'Teaching Factory',
                    'subtitle' => 'Simulasi proyek nyata',
                ],
            ],
        ];
    }

    private function testimonial(): array
    {
        return [
            'eyebrow' => 'Suara Alumni & Mitra',
            'title' => 'Testimoni Lulusan',
            'quote' => 'Pembelajaran berbasis praktik di bengkel dan laboratorium Poliban membuat saya langsung siap menangani proyek sistem kontrol industri sejak hari pertama bekerja.',
            'name' => 'Rahmawati Putri, A.Md.T.',
            'role' => 'Alumni Teknik Informatika 2024 • Software Engineer',
            'image' => 'images/alumni_portrait.jpg',
            'image_alt' => 'Rahmawati Putri, Alumni Poliban',
        ];
    }
}

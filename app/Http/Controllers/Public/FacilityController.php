<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.facilities', [
            'header' => [
                'eyebrow' => 'Sarana & Prasarana',
                'title' => 'Fasilitas Kampus',
                'subtitle' => 'Sarana pembelajaran dan praktik yang dirancang menyerupai lingkungan kerja industri untuk mendukung kompetensi mahasiswa.',
            ],
            'featured' => [
                'eyebrow' => 'Fasilitas Unggulan',
                'title' => 'Laboratorium Terpadu & Bengkel Praktik',
                'description' => 'Gedung Laboratorium Terpadu dan Smart Classroom dilengkapi perangkat otomasi industri, simulator jaringan serat optik, serta ruang praktik berbasis proyek lintas jurusan.',
                'image' => 'images/facility_workshop.jpg',
                'image_alt' => 'Bengkel Praktik dan Laboratorium Poliban',
                'points' => [
                    '14 ruang laboratorium baru dengan perangkat otomasi PLC',
                    'Smart Classroom dengan jaringan komputasi berkecepatan tinggi',
                    'Dimanfaatkan sebagai tempat uji kompetensi resmi LSP-P1',
                ],
            ],
            'stats' => [
                ['value' => '38', 'label' => 'Laboratorium & Bengkel'],
                ['value' => '14', 'label' => 'Ruang Smart Classroom'],
                ['value' => '24', 'label' => 'Ruang Studio Praktik'],
                ['value' => '2.400', 'label' => 'Koleksi Perpustakaan Digital'],
            ],
            'facilities' => [
                [
                    'name' => 'Laboratorium Terpadu',
                    'category' => 'Laboratorium',
                    'icon' => 'biotech',
                    'description' => 'Laboratorium rekayasa lintas jurusan untuk praktikum otomasi, elektronika, mekanika, dan pengujian material.',
                    'points' => ['Perangkat otomasi PLC', 'Meja kerja ergonomis', 'Kapasitas 30 mahasiswa per sesi'],
                ],
                [
                    'name' => 'Smart Classroom',
                    'category' => 'Ruang Belajar',
                    'icon' => 'co_present',
                    'description' => 'Ruang kelas interaktif dengan perangkat presentasi digital, jaringan berkecepatan tinggi, dan tata ruang kolaboratif.',
                    'points' => ['Panel tampilan interaktif', 'Akses jaringan kampus', 'Pengaturan kelas fleksibel'],
                ],
                [
                    'name' => 'Perpustakaan Digital',
                    'category' => 'Literatur',
                    'icon' => 'local_library',
                    'description' => 'Layanan perpustakaan dengan koleksi cetak dan akses jurnal nasional maupun internasional untuk mendukung pembelajaran.',
                    'points' => ['Akses jurnal nasional', 'Ruang baca tenang', 'Katalog koleksi daring'],
                ],
                [
                    'name' => 'Teaching Factory',
                    'category' => 'Pembelajaran Industri',
                    'icon' => 'business_center',
                    'description' => 'Unit produksi dan pembelajaran yang mensimulasikan proyek nyata dari mitra industri untuk melatih kesiapan kerja.',
                    'points' => ['Simulasi proyek nyata', 'Bimbingan instruktur industri', 'Evaluasi berbasis standar kerja'],
                ],
                [
                    'name' => 'Bengkel Alat Berat',
                    'category' => 'Bengkel',
                    'icon' => 'construction',
                    'description' => 'Bengkel praktik untuk perawatan mesin diesel, sistem hidrolik, kelistrikan, dan prosedur keselamatan kerja alat berat.',
                    'points' => ['Unit peraga alat berat', 'Peralatan diagnosis mesin', 'Area kerja berstandar K3'],
                ],
                [
                    'name' => 'Auditorium & Pusat Kegiatan Mahasiswa',
                    'category' => 'Kemahasiswaan',
                    'icon' => 'account_balance',
                    'description' => 'Ruang serbaguna untuk kegiatan akademik, wisuda, seminar nasional, dan aktivitas organisasi kemahasiswaan.',
                    'points' => ['Kapasitas acara besar', 'Panggung dan tata suara', 'Ruang sekretariat organisasi'],
                ],
            ],
        ]);
    }
}

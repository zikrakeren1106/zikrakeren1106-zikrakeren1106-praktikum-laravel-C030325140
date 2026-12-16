<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Seed the campus facilities.
     */
    public function run(): void
    {
        $facilities = [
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
        ];

        foreach ($facilities as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                array_merge($facility, [
                    'image' => 'images/facility_workshop.jpg',
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]),
            );
        }
    }
}

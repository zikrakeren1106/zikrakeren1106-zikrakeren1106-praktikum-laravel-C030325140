<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.study-programs', [
            'header' => [
                'eyebrow' => 'Pendidikan Vokasi',
                'title' => 'Program Studi',
                'subtitle' => 'Pilih jalur pendidikan vokasi yang sesuai dengan minat dan karier Anda. Seluruh program studi dirancang berbasis praktik dan kemitraan industri.',
            ],
            'degrees' => [
                ['value' => 'all', 'label' => 'Semua Jenjang'],
                ['value' => 'D3', 'label' => 'D3 — Diploma Tiga'],
                ['value' => 'D4', 'label' => 'D4 — Sarjana Terapan'],
            ],
            'programs' => $this->programs(),
        ]);
    }

    private function programs(): array
    {
        return [
            [
                'code' => 'D3-TI',
                'name' => 'Teknik Informatika',
                'degree' => 'D3',
                'degree_label' => 'Diploma Tiga',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Unggul',
                'icon' => 'computer',
                'description' => 'Rekayasa perangkat lunak, jaringan komputer, dan sistem cerdas berbasis proyek industri.',
            ],
            [
                'code' => 'D3-TL',
                'name' => 'Teknik Listrik',
                'degree' => 'D3',
                'degree_label' => 'Diploma Tiga',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Baik Sekali',
                'icon' => 'bolt',
                'description' => 'Instalasi listrik industri, otomasi, proteksi, dan pemeliharaan sistem kelistrikan.',
            ],
            [
                'code' => 'D3-TE',
                'name' => 'Teknik Elektronika',
                'degree' => 'D3',
                'degree_label' => 'Diploma Tiga',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Unggul',
                'icon' => 'memory',
                'description' => 'Sistem embedded, elektronika daya, instrumentasi, dan kontrol industri.',
            ],
            [
                'code' => 'D4-SIKC',
                'name' => 'Sistem Informasi Kota Cerdas',
                'degree' => 'D4',
                'degree_label' => 'Sarjana Terapan',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Unggul',
                'icon' => 'location_city',
                'description' => 'Perancangan layanan digital, analisis data, dan solusi smart city untuk pemerintah daerah.',
            ],
            [
                'code' => 'D3-TM',
                'name' => 'Teknik Mesin',
                'degree' => 'D3',
                'degree_label' => 'Diploma Tiga',
                'department' => 'Teknik Mesin',
                'accreditation' => 'Baik Sekali',
                'icon' => 'precision_manufacturing',
                'description' => 'Proses manufaktur, perawatan mesin, CAD/CAM, dan pengelasan berstandar industri.',
            ],
            [
                'code' => 'D3-TAB',
                'name' => 'Teknik Alat Berat',
                'degree' => 'D3',
                'degree_label' => 'Diploma Tiga',
                'department' => 'Teknik Mesin',
                'accreditation' => 'Unggul',
                'icon' => 'construction',
                'description' => 'Diagnosis dan perawatan mesin diesel, hidrolik, serta kelistrikan alat berat.',
            ],
            [
                'code' => 'D4-TRO',
                'name' => 'Teknologi Rekayasa Otomotif',
                'degree' => 'D4',
                'degree_label' => 'Sarjana Terapan',
                'department' => 'Teknik Mesin',
                'accreditation' => 'Baik Sekali',
                'icon' => 'directions_car',
                'description' => 'Teknologi kendaraan modern, sistem kontrol elektronik, dan manajemen bengkel.',
            ],
            [
                'code' => 'D3-TS',
                'name' => 'Teknik Sipil',
                'degree' => 'D3',
                'degree_label' => 'Diploma Tiga',
                'department' => 'Teknik Sipil & Kebumian',
                'accreditation' => 'Unggul',
                'icon' => 'engineering',
                'description' => 'Perencanaan dan pelaksanaan bangunan sipil, gambar teknik, serta manajemen konstruksi.',
            ],
            [
                'code' => 'D3-TP',
                'name' => 'Teknik Pertambangan',
                'degree' => 'D3',
                'degree_label' => 'Diploma Tiga',
                'department' => 'Teknik Sipil & Kebumian',
                'accreditation' => 'Baik Sekali',
                'icon' => 'terrain',
                'description' => 'Eksplorasi, penambangan, pengolahan bahan galian, dan keselamatan pertambangan.',
            ],
            [
                'code' => 'D4-TRKJJ',
                'name' => 'Teknologi Rekayasa Konstruksi Jalan dan Jembatan',
                'degree' => 'D4',
                'degree_label' => 'Sarjana Terapan',
                'department' => 'Teknik Sipil & Kebumian',
                'accreditation' => 'Unggul',
                'icon' => 'architecture',
                'description' => 'Perancangan infrastruktur jalan dan jembatan berbasis teknologi BIM dan standar nasional.',
            ],
        ];
    }
}

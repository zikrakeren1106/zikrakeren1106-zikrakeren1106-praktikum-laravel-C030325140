<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed the static pages content.
     */
    public function run(): void
    {
        Page::query()->updateOrCreate(
            ['slug' => 'profil-institusi'],
            [
                'title' => 'Politeknik Negeri Banjarmasin',
                'content' => 'Politeknik Negeri Banjarmasin (Poliban) merupakan perguruan tinggi vokasi negeri yang berkedudukan di Banjarmasin, Kalimantan Selatan.',
                'data' => [
                    'eyebrow' => 'Tentang Poliban',
                    'heading' => 'Kampus Vokasi Unggul & Berdaya Saing',
                    'paragraphs' => [
                        'Politeknik Negeri Banjarmasin (Poliban) merupakan perguruan tinggi vokasi negeri yang berkedudukan di Banjarmasin, Kalimantan Selatan. Poliban menyelenggarakan pendidikan Diploma Tiga dan Sarjana Terapan yang berorientasi pada penguasaan keterampilan teknis, sikap kerja profesional, dan kemampuan beradaptasi dengan kebutuhan dunia industri.',
                        'Pembelajaran di Poliban dirancang berbasis proyek dan praktik laboratorium dengan dukungan dosen berpengalaman serta kemitraan aktif bersama perusahaan nasional, lembaga sertifikasi profesi, dan pemerintah daerah.',
                    ],
                    'identity' => [
                        ['label' => 'Nama Institusi', 'value' => 'Politeknik Negeri Banjarmasin'],
                        ['label' => 'Bentuk', 'value' => 'Politeknik (Pendidikan Vokasi)'],
                        ['label' => 'Status', 'value' => 'Perguruan Tinggi Negeri'],
                        ['label' => 'Lokasi', 'value' => 'Kayutangi, Banjarmasin Utara, Kalimantan Selatan'],
                    ],
                    'stats' => [
                        ['value' => '5.480', 'label' => 'Mahasiswa Aktif'],
                        ['value' => '24', 'label' => 'Program Studi Vokasi'],
                        ['value' => '142', 'label' => 'Mitra Industri Aktif'],
                        ['value' => '38', 'label' => 'Laboratorium & Bengkel'],
                    ],
                ],
                'image' => 'images/hero_campus.jpg',
                'is_published' => true,
            ],
        );

        Page::query()->updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'title' => 'Visi & Misi',
                'content' => 'Menjadi perguruan tinggi vokasi terkemuka di Asia Tenggara pada tahun 2030 yang unggul dalam pendidikan, penelitian terapan, dan pengabdian kepada masyarakat berbasis kemitraan industri.',
                'data' => [
                    'eyebrow' => 'Arah Institusi',
                    'heading' => 'Visi & Misi',
                    'missions' => [
                        'Menyelenggarakan pendidikan vokasi berbasis kompetensi dan proyek nyata yang selaras dengan kebutuhan dunia usaha dan dunia industri.',
                        'Mengembangkan penelitian terapan dan inovasi yang memberi nilai tambah bagi masyarakat dan industri daerah.',
                        'Melaksanakan pengabdian kepada masyarakat melalui transfer teknologi dan pemberdayaan ekonomi kreatif.',
                        'Membangun kemitraan strategis dengan industri nasional, lembaga sertifikasi profesi, dan mitra internasional.',
                        'Menumbuhkan budaya mutu, integritas, dan pelayanan prima di seluruh sivitas akademika.',
                    ],
                ],
                'is_published' => true,
            ],
        );

        Page::query()->updateOrCreate(
            ['slug' => 'sambutan'],
            [
                'title' => 'Sambutan Direktur',
                'content' => 'Transformasi pendidikan vokasi menuntut kolaborasi yang erat antara kampus dan industri. Melalui penguatan teaching factory, sertifikasi kompetensi, dan riset terapan, Poliban terus berkomitmen mencetak lulusan yang siap kerja, siap wirausaha, dan berkontribusi bagi pembangunan daerah.',
                'data' => [
                    'eyebrow' => 'Pimpinan Institusi',
                    'heading' => 'Sambutan Direktur',
                    'name' => 'Joni Riadi, S.S.T., M.T.',
                    'role' => 'Direktur Politeknik Negeri Banjarmasin',
                    'nip' => 'NIP. 19740812 200112 1 002',
                ],
                'image' => 'images/director_portrait.jpg',
                'is_published' => true,
            ],
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Seed the initial news and announcements.
     */
    public function run(): void
    {
        $authorId = User::query()->where('role', User::ROLE_ADMIN)->value('id');

        $news = [
            [
                'slug' => 'poliban-resmikan-gedung-laboratorium-terpadu-dan-smart-classroom',
                'category' => 'Akademik',
                'title' => 'Poliban Resmikan Gedung Laboratorium Terpadu dan Smart Classroom',
                'excerpt' => 'Fasilitas baru dilengkapi perangkat otomasi industri dan jaringan komputasi berkecepatan tinggi untuk mendukung praktikum mahasiswa.',
                'image' => 'images/news_lab.jpg',
                'published_at' => '2026-12-15 08:00:00',
                'views' => 1284,
                'content' => [
                    'Banjarmasin - Politeknik Negeri Banjarmasin (Poliban) secara resmi mengoperasikan Gedung Laboratorium Terpadu dan Smart Classroom berlantai empat di kawasan kampus Kayutangi, Selasa (15/12/2026). Peresmian fasilitas baru ini menjadi bagian dari penguatan ekosistem pendidikan vokasi yang selaras dengan kebutuhan industri modern di Kalimantan Selatan.',
                    'Direktur Poliban, Joni Riadi, S.S.T., M.T., menyampaikan bahwa pembangunan gedung ini dirancang untuk mengakomodasi pembelajaran berbasis proyek lintas jurusan. Sebanyak 14 ruang laboratorium baru kini dilengkapi perangkat otomasi PLC, simulator jaringan serat optik, serta laboratorium rekayasa perangkat lunak.',
                    'Selain untuk kegiatan praktikum reguler mahasiswa D3 dan Sarjana Terapan, fasilitas ini juga akan dimanfaatkan oleh Lembaga Sertifikasi Profesi (LSP-P1) Poliban sebagai tempat uji kompetensi resmi bagi calon tenaga teknis daerah.',
                ],
            ],
            [
                'slug' => 'sinergi-vokasi-poliban-teken-mou-dengan-12-perusahaan-pertambangan-kalsel',
                'category' => 'Kerja Sama',
                'title' => 'Sinergi Vokasi: Poliban Teken MoU dengan 12 Perusahaan Pertambangan Kalsel',
                'excerpt' => 'Program magang bersertifikat dan penyelarasan kurikulum alat berat resmi diperluas mulai semester genap mendatang.',
                'image' => 'images/news_industry.jpg',
                'published_at' => '2026-12-12 08:00:00',
                'views' => 986,
                'content' => [
                    'Banjarmasin - Politeknik Negeri Banjarmasin menandatangani nota kesepahaman (MoU) dengan 12 perusahaan pertambangan dan kontraktor alat berat di Kalimantan Selatan. Kerja sama ini mencakup program magang bersertifikat, penyelarasan kurikulum, serta penyerapan lulusan.',
                    'Direktur Poliban, Joni Riadi, menyebut kolaborasi tersebut sebagai wujud nyata link and match antara pendidikan vokasi dan dunia industri. Melalui skema ini, mahasiswa akan mendapatkan pengalaman kerja nyata di lokasi tambang dan bengkel perusahaan mitra.',
                    'Program magang bersertifikat dan penyelarasan kurikulum alat berat akan resmi diperluas mulai semester genap mendatang. Perusahaan mitra juga membuka kesempatan rekrutmen lebih awal bagi mahasiswa berprestasi.',
                ],
            ],
            [
                'slug' => 'sebanyak-1142-lulusan-poliban-ikuti-pengukuhan-wisuda-ke-36',
                'category' => 'Kemahasiswaan',
                'title' => 'Sebanyak 1.142 Lulusan Poliban Ikuti Pengukuhan Wisuda Ke-36',
                'excerpt' => 'Sebanyak 68 persen wisudawan telah mengantongi sertifikat kompetensi BNSP dan tawaran kerja sebelum prosesi wisuda.',
                'image' => 'images/news_graduation.jpg',
                'published_at' => '2026-12-09 08:00:00',
                'views' => 1520,
                'content' => [
                    'Banjarmasin - Sebanyak 1.142 lulusan Politeknik Negeri Banjarmasin mengikuti prosesi pengukuhan wisuda ke-36 yang digelar di kampus Kayutangi. Momen ini menandai berakhirnya masa studi para mahasiswa program Diploma Tiga dan Sarjana Terapan.',
                    'Direktur Poliban dalam sambutannya menyampaikan apresiasi kepada para wisudawan dan orang tua. Ia menegaskan bahwa 68 persen wisudawan telah mengantongi sertifikat kompetensi BNSP dan tawaran kerja sebelum prosesi wisuda.',
                    'Para lulusan diharapkan terus menjalin hubungan dengan kampus melalui program tracer study dan berperan sebagai mitra dalam pengembangan kurikulum berbasis industri.',
                ],
            ],
            [
                'slug' => 'jurusan-teknik-mesin-gelar-uji-kompetensi-teknisi-alat-berat-angkatan-xiv',
                'category' => 'Akademik',
                'title' => 'Jurusan Teknik Mesin Gelar Uji Kompetensi Teknisi Alat Berat Angkatan XIV',
                'excerpt' => 'Sebanyak 84 mahasiswa mengikuti asesmen langsung bersama asesor industri untuk memastikan kesiapan kerja di lapangan.',
                'image' => 'images/facility_workshop.jpg',
                'published_at' => '2026-12-05 08:00:00',
                'views' => 743,
                'content' => [
                    'Banjarmasin - Jurusan Teknik Mesin Politeknik Negeri Banjarmasin menyelenggarakan uji kompetensi teknisi alat berat angkatan XIV. Sebanyak 84 mahasiswa mengikuti asesmen yang meliputi pemeriksaan mesin, sistem hidrolik, kelistrikan, dan prosedur keselamatan kerja.',
                    'Asesmen dilakukan langsung oleh asesor dari industri dan Lembaga Sertifikasi Profesi (LSP-P1) Poliban. Setiap peserta harus menyelesaikan studi kasus kerusakan alat berat dan menjelaskan langkah perbaikan secara sistematis.',
                    'Kegiatan ini merupakan bagian dari komitmen jurusan untuk memastikan kesiapan kerja mahasiswa sebelum terjun ke lapangan. Mahasiswa yang lulus akan memperoleh sertifikat kompetensi yang diakui industri.',
                ],
            ],
            [
                'slug' => 'tim-robotika-poliban-raih-juara-harapan-ii-kontes-robot-indonesia-regional',
                'category' => 'Prestasi',
                'title' => 'Tim Robotika Poliban Raih Juara Harapan II Kontes Robot Indonesia Regional',
                'excerpt' => 'Inovasi robot pemadam api otonom karya mahasiswa Teknik Elektro berhasil melaju ke babak nasional.',
                'image' => 'images/hero_campus.jpg',
                'published_at' => '2026-12-01 08:00:00',
                'views' => 612,
                'content' => [
                    'Banjarmasin - Tim Robotika Politeknik Negeri Banjarmasin berhasil meraih Juara Harapan II pada Kontes Robot Indonesia tingkat regional. Inovasi robot pemadam api otonom karya mahasiswa Teknik Elektro tersebut berhasil melaju ke babak nasional.',
                    'Robot dirancang untuk mendeteksi sumber api, memetakan ruangan, dan memadamkan titik api secara mandiri menggunakan sensor termal serta navigasi berbasis mikrokontroler.',
                    'Pembimbing tim menyatakan bahwa capaian ini merupakan hasil kerja keras mahasiswa dalam mengikuti program pelatihan robotika di laboratorium kampus.',
                ],
            ],
            [
                'slug' => 'p3m-poliban-dampingi-digitalisasi-45-umkm-binaan-di-kota-banjarmasin',
                'category' => 'Kegiatan',
                'title' => 'P3M Poliban Dampingi Digitalisasi 45 UMKM Binaan di Kota Banjarmasin',
                'excerpt' => 'Program pengabdian masyarakat fokus pada pencatatan keuangan digital dan sistem pemasaran terpadu bagi pelaku usaha lokal.',
                'image' => 'images/news_industry.jpg',
                'published_at' => '2026-11-27 08:00:00',
                'views' => 528,
                'content' => [
                    'Banjarmasin - Pusat Penelitian dan Pengabdian kepada Masyarakat (P3M) Politeknik Negeri Banjarmasin mendampingi digitalisasi 45 UMKM binaan di Kota Banjarmasin. Program pengabdian masyarakat ini fokus pada pencatatan keuangan digital dan sistem pemasaran terpadu.',
                    'Mahasiswa dan dosen pendamping membantu pelaku usaha memahami penggunaan aplikasi pembukuan sederhana, pencatatan stok, serta pengelolaan katalog produk secara daring.',
                    'Melalui pendampingan ini, pelaku usaha lokal diharapkan mampu meningkatkan efisiensi operasional dan memperluas jangkauan pasar di Kalimantan Selatan.',
                ],
            ],
        ];

        foreach ($news as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $authorId,
                    'type' => Post::TYPE_NEWS,
                    'category' => $item['category'],
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => implode("\n\n", $item['content']),
                    'image' => $item['image'],
                    'published_at' => $item['published_at'],
                    'views' => $item['views'],
                ],
            );
        }

        $announcements = [
            [
                'slug' => 'jadwal-registrasi-ulang-mahasiswa-semester-genap-2026-2027',
                'title' => 'Jadwal Registrasi Ulang Mahasiswa Semester Genap 2026/2027',
                'published_at' => '2026-12-14 08:00:00',
            ],
            [
                'slug' => 'pembukaan-pendaftaran-wisuda-ke-37-politeknik-negeri-banjarmasin',
                'title' => 'Pembukaan Pendaftaran Wisuda Ke-37 Politeknik Negeri Banjarmasin',
                'published_at' => '2026-12-11 08:00:00',
            ],
            [
                'slug' => 'pengumuman-penerima-beasiswa-kip-kuliah-prestasi-tahun-2026',
                'title' => 'Pengumuman Penerima Beasiswa KIP-Kuliah & Prestasi Tahun 2026',
                'published_at' => '2026-12-08 08:00:00',
            ],
            [
                'slug' => 'kalender-akademik-jadwal-ujian-akhir-semester-ganjil',
                'title' => 'Kalender Akademik & Jadwal Ujian Akhir Semester Ganjil',
                'published_at' => '2026-12-03 08:00:00',
            ],
        ];

        foreach ($announcements as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $authorId,
                    'type' => Post::TYPE_ANNOUNCEMENT,
                    'category' => 'Pengumuman',
                    'title' => $item['title'],
                    'excerpt' => null,
                    'content' => $item['title'].'. Informasi lengkap dapat diperoleh melalui bagian akademik dan kemahasiswaan Politeknik Negeri Banjarmasin.',
                    'image' => null,
                    'published_at' => $item['published_at'],
                    'views' => 0,
                ],
            );
        }
    }
}

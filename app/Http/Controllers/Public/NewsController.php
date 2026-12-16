<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $articles = $this->articles();

        return view('pages.news.index', [
            'header' => [
                'eyebrow' => 'Kabar Kampus',
                'title' => 'Berita & Siaran Pers Poliban',
                'subtitle' => 'Liputan resmi kegiatan akademik, kerja sama industri, riset terapan, dan prestasi mahasiswa Politeknik Negeri Banjarmasin.',
            ],
            'articles' => $articles,
            'categories' => ['Akademik', 'Kerja Sama', 'Kemahasiswaan'],
        ]);
    }

    public function show(string $slug): View
    {
        $articles = $this->articles();
        $article = collect($articles)->firstWhere('slug', $slug);

        abort_if($article === null, 404);

        $related = collect($articles)
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('pages.news.show', [
            'article' => $article,
            'related' => $related,
            'summary' => [
                'title' => 'Informasi SPMB 2026',
                'description' => 'Pendaftaran jalur Seleksi Nasional Berbasis Prestasi dan Ujian Mandiri Poliban dibuka mulai Januari 2027.',
            ],
        ]);
    }

    private function articles(): array
    {
        return [
            [
                'slug' => 'poliban-resmikan-gedung-laboratorium-terpadu-dan-smart-classroom',
                'category' => 'Akademik',
                'date_short' => '15 Des 2026',
                'date_long' => '15 Desember 2026',
                'title' => 'Poliban Resmikan Gedung Laboratorium Terpadu dan Smart Classroom',
                'excerpt' => 'Fasilitas baru dilengkapi perangkat otomasi industri dan jaringan komputasi berkecepatan tinggi untuk mendukung praktikum mahasiswa.',
                'image' => 'images/news_lab.jpg',
                'image_alt' => 'Mahasiswa di Laboratorium Terpadu Poliban',
                'caption' => 'Mahasiswa Jurusan Teknik Elektro dan Informatika mengikuti sesi uji coba perangkat laboratorium terpadu, Selasa (15/12/2026).',
                'author' => 'Humas Politeknik Negeri Banjarmasin',
                'views' => '1.284',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Politeknik Negeri Banjarmasin (Poliban) secara resmi mengoperasikan Gedung Laboratorium Terpadu dan Smart Classroom berlantai empat di kawasan kampus Kayutangi, Selasa (15/12/2026). Peresmian fasilitas baru ini menjadi bagian dari penguatan ekosistem pendidikan vokasi yang selaras dengan kebutuhan industri modern di Kalimantan Selatan.'],
                    ['type' => 'quote', 'text' => 'Mahasiswa vokasi harus belajar menggunakan peralatan yang sama dengan yang mereka temui di industri. Dengan laboratorium terpadu ini, transisi lulusan ke dunia kerja akan semakin cepat dan presisi.'],
                    ['type' => 'paragraph', 'text' => 'Direktur Poliban, Joni Riadi, S.S.T., M.T., menyampaikan bahwa pembangunan gedung ini dirancang untuk mengakomodasi pembelajaran berbasis proyek lintas jurusan. Sebanyak 14 ruang laboratorium baru kini dilengkapi perangkat otomasi PLC, simulator jaringan serat optik, serta laboratorium rekayasa perangkat lunak.'],
                    ['type' => 'paragraph', 'text' => 'Selain untuk kegiatan praktikum reguler mahasiswa D3 dan Sarjana Terapan, fasilitas ini juga akan dimanfaatkan oleh Lembaga Sertifikasi Profesi (LSP-P1) Poliban sebagai tempat uji kompetensi resmi bagi calon tenaga teknis daerah.'],
                ],
                'topics' => ['Fasilitas Kampus', 'Pendidikan Vokasi', 'Laboratorium'],
            ],
            [
                'slug' => 'sinergi-vokasi-poliban-teken-mou-dengan-12-perusahaan-pertambangan-kalsel',
                'category' => 'Kerja Sama',
                'date_short' => '12 Des 2026',
                'date_long' => '12 Desember 2026',
                'title' => 'Sinergi Vokasi: Poliban Teken MoU dengan 12 Perusahaan Pertambangan Kalsel',
                'excerpt' => 'Program magang bersertifikat dan penyelarasan kurikulum alat berat resmi diperluas mulai semester genap mendatang.',
                'image' => 'images/news_industry.jpg',
                'image_alt' => 'Penandatanganan Kerja Sama Industri',
                'caption' => 'Penandatanganan nota kesepahaman antara Poliban dan perwakilan perusahaan pertambangan di Kalimantan Selatan.',
                'author' => 'Humas Politeknik Negeri Banjarmasin',
                'views' => '986',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Politeknik Negeri Banjarmasin menandatangani nota kesepahaman (MoU) dengan 12 perusahaan pertambangan dan kontraktor alat berat di Kalimantan Selatan. Kerja sama ini mencakup program magang bersertifikat, penyelarasan kurikulum, serta penyerapan lulusan.'],
                    ['type' => 'paragraph', 'text' => 'Direktur Poliban, Joni Riadi, menyebut kolaborasi tersebut sebagai wujud nyata link and match antara pendidikan vokasi dan dunia industri. Melalui skema ini, mahasiswa akan mendapatkan pengalaman kerja nyata di lokasi tambang dan bengkel perusahaan mitra.'],
                    ['type' => 'quote', 'text' => 'Kami ingin setiap lulusan Poliban tidak hanya menguasai teori, tetapi juga terbiasa dengan standar keselamatan dan produktivitas industri.'],
                    ['type' => 'paragraph', 'text' => 'Program magang bersertifikat dan penyelarasan kurikulum alat berat akan resmi diperluas mulai semester genap mendatang. Perusahaan mitra juga membuka kesempatan rekrutmen lebih awal bagi mahasiswa berprestasi.'],
                ],
                'topics' => ['Kerja Sama', 'Magang', 'Industri'],
            ],
            [
                'slug' => 'sebanyak-1142-lulusan-poliban-ikuti-pengukuhan-wisuda-ke-36',
                'category' => 'Kemahasiswaan',
                'date_short' => '09 Des 2026',
                'date_long' => '9 Desember 2026',
                'title' => 'Sebanyak 1.142 Lulusan Poliban Ikuti Pengukuhan Wisuda Ke-36',
                'excerpt' => 'Sebanyak 68 persen wisudawan telah mengantongi sertifikat kompetensi BNSP dan tawaran kerja sebelum prosesi wisuda.',
                'image' => 'images/news_graduation.jpg',
                'image_alt' => 'Wisuda Politeknik Negeri Banjarmasin',
                'caption' => 'Prosesi pengukuhan wisudawan Politeknik Negeri Banjarmasin di Gedung Serbaguna Kampus Kayutangi.',
                'author' => 'Humas Politeknik Negeri Banjarmasin',
                'views' => '1.520',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Sebanyak 1.142 lulusan Politeknik Negeri Banjarmasin mengikuti prosesi pengukuhan wisuda ke-36 yang digelar di kampus Kayutangi. Momen ini menandai berakhirnya masa studi para mahasiswa program Diploma Tiga dan Sarjana Terapan.'],
                    ['type' => 'paragraph', 'text' => 'Direktur Poliban dalam sambutannya menyampaikan apresiasi kepada para wisudawan dan orang tua. Ia menegaskan bahwa 68 persen wisudawan telah mengantongi sertifikat kompetensi BNSP dan tawaran kerja sebelum prosesi wisuda.'],
                    ['type' => 'quote', 'text' => 'Kesuksesan lulusan vokasi diukur dari kemampuannya memberikan solusi nyata di tempat kerja dan memberikan manfaat bagi masyarakat.'],
                    ['type' => 'paragraph', 'text' => 'Para lulusan diharapkan terus menjalin hubungan dengan kampus melalui program tracer study dan berperan sebagai mitra dalam pengembangan kurikulum berbasis industri.'],
                ],
                'topics' => ['Kemahasiswaan', 'Wisuda', 'Lulusan'],
            ],
            [
                'slug' => 'jurusan-teknik-mesin-gelar-uji-kompetensi-teknisi-alat-berat-angkatan-xiv',
                'category' => 'Akademik',
                'date_short' => '05 Des 2026',
                'date_long' => '5 Desember 2026',
                'title' => 'Jurusan Teknik Mesin Gelar Uji Kompetensi Teknisi Alat Berat Angkatan XIV',
                'excerpt' => 'Sebanyak 84 mahasiswa mengikuti asesmen langsung bersama asesor industri untuk memastikan kesiapan kerja di lapangan.',
                'image' => 'images/facility_workshop.jpg',
                'image_alt' => 'Workshop Alat Berat Poliban',
                'caption' => 'Mahasiswa Teknik Alat Berat mengikuti asesmen praktik di bengkel alat berat Poliban.',
                'author' => 'Humas Politeknik Negeri Banjarmasin',
                'views' => '743',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Jurusan Teknik Mesin Politeknik Negeri Banjarmasin menyelenggarakan uji kompetensi teknisi alat berat angkatan XIV. Sebanyak 84 mahasiswa mengikuti asesmen yang meliputi pemeriksaan mesin, sistem hidrolik, kelistrikan, dan prosedur keselamatan kerja.'],
                    ['type' => 'paragraph', 'text' => 'Asesmen dilakukan langsung oleh asesor dari industri dan Lembaga Sertifikasi Profesi (LSP-P1) Poliban. Setiap peserta harus menyelesaikan studi kasus kerusakan alat berat dan menjelaskan langkah perbaikan secara sistematis.'],
                    ['type' => 'paragraph', 'text' => 'Kegiatan ini merupakan bagian dari komitmen jurusan untuk memastikan kesiapan kerja mahasiswa sebelum terjun ke lapangan. Mahasiswa yang lulus akan memperoleh sertifikat kompetensi yang diakui industri.'],
                ],
                'topics' => ['Akademik', 'Uji Kompetensi', 'Alat Berat'],
            ],
            [
                'slug' => 'tim-robotika-poliban-raih-juara-harapan-ii-kontes-robot-indonesia-regional',
                'category' => 'Kemahasiswaan',
                'date_short' => '01 Des 2026',
                'date_long' => '1 Desember 2026',
                'title' => 'Tim Robotika Poliban Raih Juara Harapan II Kontes Robot Indonesia Regional',
                'excerpt' => 'Inovasi robot pemadam api otonom karya mahasiswa Teknik Elektro berhasil melaju ke babak nasional.',
                'image' => 'images/hero_campus.jpg',
                'image_alt' => 'Kampus Politeknik Negeri Banjarmasin',
                'caption' => 'Tim Robotika Poliban mempersiapkan robot pemadam api otonom sebelum laga regional.',
                'author' => 'Humas Politeknik Negeri Banjarmasin',
                'views' => '612',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Tim Robotika Politeknik Negeri Banjarmasin berhasil meraih Juara Harapan II pada Kontes Robot Indonesia tingkat regional. Inovasi robot pemadam api otonom karya mahasiswa Teknik Elektro tersebut berhasil melaju ke babak nasional.'],
                    ['type' => 'paragraph', 'text' => 'Robot dirancang untuk mendeteksi sumber api, memetakan ruangan, dan memadamkan titik api secara mandiri menggunakan sensor termal serta navigasi berbasis mikrokontroler.'],
                    ['type' => 'paragraph', 'text' => 'Pembimbing tim menyatakan bahwa capaian ini merupakan hasil kerja keras mahasiswa dalam mengikuti program pelatihan robotika di laboratorium kampus.'],
                ],
                'topics' => ['Kemahasiswaan', 'Prestasi Mahasiswa', 'Robotika'],
            ],
            [
                'slug' => 'p3m-poliban-dampingi-digitalisasi-45-umkm-binaan-di-kota-banjarmasin',
                'category' => 'Kerja Sama',
                'date_short' => '27 Nov 2026',
                'date_long' => '27 November 2026',
                'title' => 'P3M Poliban Dampingi Digitalisasi 45 UMKM Binaan di Kota Banjarmasin',
                'excerpt' => 'Program pengabdian masyarakat fokus pada pencatatan keuangan digital dan sistem pemasaran terpadu bagi pelaku usaha lokal.',
                'image' => 'images/news_industry.jpg',
                'image_alt' => 'Riset Terapan Pemerintah Daerah',
                'caption' => 'Pelatihan pencatatan keuangan digital bagi pelaku UMKM binaan Poliban.',
                'author' => 'Humas Politeknik Negeri Banjarmasin',
                'views' => '528',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Banjarmasin — Pusat Penelitian dan Pengabdian kepada Masyarakat (P3M) Politeknik Negeri Banjarmasin mendampingi digitalisasi 45 UMKM binaan di Kota Banjarmasin. Program pengabdian masyarakat ini fokus pada pencatatan keuangan digital dan sistem pemasaran terpadu.'],
                    ['type' => 'paragraph', 'text' => 'Mahasiswa dan dosen pendamping membantu pelaku usaha memahami penggunaan aplikasi pembukuan sederhana, pencatatan stok, serta pengelolaan katalog produk secara daring.'],
                    ['type' => 'paragraph', 'text' => 'Melalui pendampingan ini, pelaku usaha lokal diharapkan mampu meningkatkan efisiensi operasional dan memperluas jangkauan pasar di Kalimantan Selatan.'],
                ],
                'topics' => ['Kerja Sama', 'Pengabdian Masyarakat', 'UMKM'],
            ],
        ];
    }
}

<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.admin.email' => 'admin@test.local',
            'portal.admin.password' => 'rahasia-uji-123',
        ]);

        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_beranda_dapat_diakses(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Politeknik Negeri Banjarmasin')
            ->assertSee('Berita Terbaru')
            ->assertSee('Pengumuman')
            ->assertSee('Program Studi Unggulan')
            ->assertSee('Fasilitas Praktik Berstandar Industri')
            ->assertSee('Testimoni Lulusan');
    }

    public function test_halaman_profil_dapat_diakses(): void
    {
        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Profil Institusi')
            ->assertSee('Visi')
            ->assertSee('Misi')
            ->assertSee('Sambutan Direktur');
    }

    public function test_halaman_program_studi_dapat_diakses(): void
    {
        $this->get(route('study-programs.index'))
            ->assertOk()
            ->assertSee('Program Studi')
            ->assertSee('Teknik Informatika')
            ->assertSee('Sistem Informasi Kota Cerdas')
            ->assertSee('Diploma Tiga')
            ->assertSee('Sarjana Terapan');
    }

    public function test_halaman_fasilitas_dapat_diakses(): void
    {
        $this->get(route('facilities.index'))
            ->assertOk()
            ->assertSee('Fasilitas Kampus')
            ->assertSee('Laboratorium Terpadu')
            ->assertSee('Perpustakaan Digital')
            ->assertSee('Teaching Factory');
    }

    public function test_halaman_daftar_berita_dapat_diakses(): void
    {
        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Berita')
            ->assertSee('Poliban Resmikan Gedung Laboratorium Terpadu')
            ->assertSee('Akademik')
            ->assertSee('Kerja Sama')
            ->assertSee('Kemahasiswaan');
    }

    public function test_halaman_detail_berita_dapat_diakses(): void
    {
        $this->get(route('news.show', 'poliban-resmikan-gedung-laboratorium-terpadu-dan-smart-classroom'))
            ->assertOk()
            ->assertSee('Poliban Resmikan Gedung Laboratorium Terpadu dan Smart Classroom')
            ->assertSee('Berita Terkait')
            ->assertSee('Kembali ke Daftar Berita')
            ->assertSee('Informasi SPMB 2026');
    }

    public function test_detail_berita_dengan_slug_tidak_dikenal_mengembalikan_404(): void
    {
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_footer_menampilkan_tautan_dari_database(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SIAKAD Mahasiswa')
            ->assertSee('Tracer Study Alumni')
            ->assertSee('Jurnal Ilmiah Poliban');
    }
}

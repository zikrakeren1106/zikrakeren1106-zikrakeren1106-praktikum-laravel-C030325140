<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesEmptyDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_tetap_aman_saat_database_kosong(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Politeknik Negeri Banjarmasin');
        $this->get(route('profile'))->assertOk()->assertSee('Profil Institusi');
        $this->get(route('study-programs.index'))->assertOk()->assertSee('Program Studi');
        $this->get(route('facilities.index'))->assertOk()->assertSee('Fasilitas Kampus');
        $this->get(route('news.index'))->assertOk()->assertSee('Berita');
        $this->get(route('news.show', 'tidak-ada'))->assertNotFound();
    }
}

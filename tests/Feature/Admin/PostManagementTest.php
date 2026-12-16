<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\CreatesFakeImages;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use CreatesFakeImages;
    use RefreshDatabase;

    public function test_admin_dapat_membuat_berita_dengan_slug_unik_otomatis(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Berita Uji Coba',
                'content' => 'Isi berita pertama.',
                'category' => 'Kegiatan',
                'published_at' => now()->subHour()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Berita Uji Coba',
                'content' => 'Isi berita kedua.',
                'published_at' => now()->subHour()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $posts = Post::query()->orderBy('id')->get();

        $this->assertCount(2, $posts);
        $this->assertSame(Post::TYPE_NEWS, $posts[0]->type);
        $this->assertSame('berita-uji-coba', $posts[0]->slug);
        $this->assertSame('berita-uji-coba-2', $posts[1]->slug);
        $this->assertSame('Umum', $posts[1]->category);
        $this->assertSame($admin->id, $posts[0]->user_id);
    }

    public function test_validasi_berita_wajib_judul_isi_dan_slug_unik(): void
    {
        $admin = User::factory()->admin()->create();
        Post::factory()->create(['slug' => 'slug-terpakai']);

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), ['title' => '', 'content' => ''])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors(['title', 'content']);

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => 'Judul Baru',
                'slug' => 'slug-terpakai',
                'content' => 'Isi berita.',
            ])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors('slug');
    }

    public function test_editor_dapat_mengelola_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Pengumuman Libur',
                'content' => 'Kampus libur pada hari Senin.',
                'published_at' => now()->subHour()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $post = Post::query()->where('slug', 'pengumuman-libur')->firstOrFail();
        $this->assertSame(Post::TYPE_ANNOUNCEMENT, $post->type);
        $this->assertSame('Pengumuman', $post->category);
        $this->assertSame($editor->id, $post->user_id);

        $this->actingAs($editor)
            ->get(route('admin.pengumuman.index', ['q' => 'Libur']))
            ->assertOk()
            ->assertSee('Pengumuman Libur');

        $this->actingAs($editor)
            ->put(route('admin.pengumuman.update', $post), [
                'title' => 'Pengumuman Libur Diperbarui',
                'content' => 'Kampus libur pada hari Selasa.',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Pengumuman Libur Diperbarui',
            'slug' => 'pengumuman-libur',
        ]);

        $this->actingAs($editor)
            ->delete(route('admin.pengumuman.destroy', $post))
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_berita_dan_pengumuman_terpisah_per_modul(): void
    {
        $admin = User::factory()->admin()->create();
        $announcement = Post::factory()->create(['type' => Post::TYPE_ANNOUNCEMENT, 'title' => 'Hanya Pengumuman']);
        $news = Post::factory()->create(['type' => Post::TYPE_NEWS, 'title' => 'Hanya Berita']);

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Hanya Berita')
            ->assertDontSee('Hanya Pengumuman');

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Hanya Pengumuman')
            ->assertDontSee('Hanya Berita');

        $this->actingAs($admin)
            ->get(route('admin.berita.edit', $announcement))
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.edit', $news))
            ->assertNotFound();
    }

    public function test_upload_dan_hapus_gambar_berita(): void
    {
        Storage::fake(config('filesystems.default'));
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Berita Bergambar',
                'content' => 'Isi berita bergambar.',
                'image' => $this->fakeImage('berita.png'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $post = Post::query()->where('slug', 'berita-bergambar')->firstOrFail();
        $oldImage = $post->image;

        $this->assertNotNull($oldImage);
        Storage::disk(config('filesystems.default'))->assertExists($oldImage);

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $post), [
                'title' => 'Berita Bergambar',
                'content' => 'Isi berita bergambar.',
                'image' => $this->fakeImage('berita-baru.png'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $post->refresh();
        $this->assertNotSame($oldImage, $post->image);
        Storage::disk(config('filesystems.default'))->assertMissing($oldImage);
        Storage::disk(config('filesystems.default'))->assertExists($post->image);

        $newImage = $post->image;
        $this->actingAs($admin)
            ->delete(route('admin.berita.destroy', $post))
            ->assertRedirect(route('admin.berita.index'));

        Storage::disk(config('filesystems.default'))->assertMissing($newImage);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_validasi_gambar_berita_harus_berkas_gambar(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => 'Berkas Salah',
                'content' => 'Isi.',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');
    }

    public function test_pencarian_dan_paginasi_daftar_berita(): void
    {
        $admin = User::factory()->admin()->create();

        Post::factory()->count(12)->sequence(
            fn ($sequence) => ['title' => 'Berita Massal '.($sequence->index + 1)],
        )->create(['type' => Post::TYPE_NEWS]);

        Post::factory()->create([
            'type' => Post::TYPE_NEWS,
            'title' => 'Berita Unik Dicari',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertViewHas('posts', fn ($posts) => $posts->count() === 10 && $posts->total() === 13)
            ->assertSee('page=2', false);

        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('posts', fn ($posts) => $posts->count() === 3);

        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['q' => 'unik dicari']))
            ->assertOk()
            ->assertViewHas('posts', fn ($posts) => $posts->total() === 1)
            ->assertSee('Berita Unik Dicari');
    }

    public function test_berita_kegiatan_dan_prestasi_tampil_di_halaman_publik(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Kegiatan Bakti Mahasiswa',
                'category' => 'Kegiatan',
                'excerpt' => 'Ringkasan kegiatan mahasiswa.',
                'content' => 'Paragraf pertama kegiatan.'."\n\n".'> Kutipan kegiatan'."\n\n".'Paragraf kedua.',
                'published_at' => now()->subDay()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Prestasi Mahasiswa Teladan',
                'category' => 'Prestasi',
                'excerpt' => 'Ringkasan prestasi mahasiswa.',
                'content' => 'Isi prestasi mahasiswa.',
                'published_at' => now()->subDay()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Kegiatan Bakti Mahasiswa')
            ->assertSee('Prestasi Mahasiswa Teladan');

        $this->get(route('news.index', ['category' => 'Prestasi']))
            ->assertOk()
            ->assertSee('Prestasi Mahasiswa Teladan')
            ->assertDontSee('Kegiatan Bakti Mahasiswa');

        $this->get(route('news.index', ['q' => 'bakti']))
            ->assertOk()
            ->assertSee('Kegiatan Bakti Mahasiswa')
            ->assertDontSee('Prestasi Mahasiswa Teladan');

        $this->get(route('news.show', 'kegiatan-bakti-mahasiswa'))
            ->assertOk()
            ->assertSee('Kegiatan Bakti Mahasiswa')
            ->assertSee('Paragraf pertama kegiatan.')
            ->assertSee('Kutipan kegiatan')
            ->assertSee('Paragraf kedua.');
    }

    public function test_pengumuman_tidak_dapat_diakses_melalui_detail_berita(): void
    {
        $announcement = Post::factory()->announcement()->create([
            'slug' => 'pengumuman-penting',
            'title' => 'Pengumuman Penting',
            'published_at' => now()->subHour(),
        ]);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertDontSee('Pengumuman Penting');

        $this->get(route('news.show', $announcement->slug))->assertNotFound();
    }

    public function test_berita_draf_atau_terjadwal_tidak_tampil_di_publik(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Berita Masa Depan',
                'content' => 'Belum waktunya terbit.',
                'published_at' => now()->addDay()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Berita Draf',
                'content' => 'Masih draf.',
            ])
            ->assertRedirect(route('admin.berita.index'));

        $this->get(route('news.index'))
            ->assertOk()
            ->assertDontSee('Berita Masa Depan')
            ->assertDontSee('Berita Draf');

        $this->get(route('news.show', 'berita-masa-depan'))->assertNotFound();
        $this->get(route('news.show', 'berita-draf'))->assertNotFound();

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Berita Masa Depan')
            ->assertSee('Berita Draf');
    }
}

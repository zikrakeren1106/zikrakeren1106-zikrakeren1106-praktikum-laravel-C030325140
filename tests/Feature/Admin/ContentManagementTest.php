<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\CreatesFakeImages;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use CreatesFakeImages;
    use RefreshDatabase;

    public function test_crud_hero_slider_dan_tampil_di_beranda(): void
    {
        Storage::fake(config('filesystems.default'));
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.hero-slides.store'), [
                'title' => 'Selamat Datang Poliban',
                'badge' => 'Kampus Vokasi',
                'description' => 'Deskripsi hero baru.',
                'image' => $this->fakeImage('hero.png'),
                'image_alt' => 'Gedung kampus',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->where('title', 'Selamat Datang Poliban')->firstOrFail();
        $this->assertTrue($slide->is_active);
        $this->assertNotNull($slide->image);
        Storage::disk(config('filesystems.default'))->assertExists($slide->image);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Selamat Datang Poliban')
            ->assertSee('Kampus Vokasi');

        $this->actingAs($admin)
            ->put(route('admin.hero-slides.update', $slide), [
                'title' => 'Judul Hero Diperbarui',
                'badge' => 'Kampus Vokasi',
                'description' => 'Deskripsi hero baru.',
                'sort_order' => 1,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();
        $this->assertFalse($slide->is_active);
        $this->assertSame('Judul Hero Diperbarui', $slide->title);
        $this->assertNotNull($slide->image);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Judul Hero Diperbarui');

        $this->actingAs($admin)
            ->get(route('admin.hero-slides.index', ['q' => 'Diperbarui']))
            ->assertOk()
            ->assertSee('Judul Hero Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }

    public function test_validasi_hero_slider_wajib_judul(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.hero-slides.create'))
            ->post(route('admin.hero-slides.store'), ['title' => ''])
            ->assertSessionHasErrors('title');
    }

    public function test_sambutan_upsert_dan_tampil_di_beranda(): void
    {
        Storage::fake(config('filesystems.default'));
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.sambutan.update'), [
                'eyebrow' => 'Pimpinan',
                'heading' => 'Sambutan Direktur Baru',
                'name' => 'Direktur Uji',
                'role' => 'Direktur',
                'nip' => 'NIP. 123',
                'content' => 'Paragraf pertama sambutan.'."\n\n".'Paragraf kedua sambutan.',
                'image' => $this->fakeImage('direktur.png'),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.sambutan.edit'));

        $page = Page::query()->where('slug', 'sambutan')->firstOrFail();
        $this->assertSame('Sambutan Direktur Baru', $page->title);
        $this->assertSame('Direktur Uji', $page->data['name']);
        $this->assertNotNull($page->image);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sambutan Direktur Baru')
            ->assertSee('Direktur Uji')
            ->assertSee('Paragraf pertama sambutan.')
            ->assertSee('Paragraf kedua sambutan.');

        // Update both the existing row and replace the uploaded image.
        $oldImage = $page->image;
        $this->actingAs($admin)
            ->put(route('admin.sambutan.update'), [
                'eyebrow' => 'Pimpinan',
                'heading' => 'Sambutan Direktur Revisi',
                'name' => 'Direktur Revisi',
                'role' => 'Direktur',
                'nip' => 'NIP. 456',
                'content' => 'Isi sambutan revisi.',
                'image' => $this->fakeImage('direktur-baru.png'),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.sambutan.edit'));

        $this->assertSame(1, Page::query()->where('slug', 'sambutan')->count());
        $page->refresh();
        $this->assertSame('Sambutan Direktur Revisi', $page->title);
        $this->assertNotSame($oldImage, $page->image);
        Storage::disk(config('filesystems.default'))->assertMissing($oldImage);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sambutan Direktur Revisi')
            ->assertDontSee('Sambutan Direktur Baru');

        $this->actingAs($admin)
            ->put(route('admin.sambutan.update'), [
                'eyebrow' => 'Pimpinan',
                'heading' => 'Sambutan Direktur Revisi',
                'name' => 'Direktur Revisi',
                'role' => 'Direktur',
                'nip' => 'NIP. 456',
                'content' => 'Isi sambutan revisi.',
                'is_published' => '0',
            ])
            ->assertRedirect(route('admin.sambutan.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Isi sambutan revisi.');
    }

    public function test_validasi_sambutan_wajib_judul_nama_dan_isi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.sambutan.edit'))
            ->put(route('admin.sambutan.update'), [
                'heading' => '',
                'name' => '',
                'content' => '',
            ])
            ->assertSessionHasErrors(['heading', 'name', 'content']);
    }

    public function test_visi_misi_upsert_dan_tampil_di_profil(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.vision-mission.update'), [
                'eyebrow' => 'Arah',
                'heading' => 'Visi Misi Baru',
                'content' => 'Visi baru institusi.',
                'missions' => "Misi pertama\nMisi kedua\n\nMisi ketiga",
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.vision-mission.edit'));

        $page = Page::query()->where('slug', 'visi-misi')->firstOrFail();
        $this->assertSame('Visi Misi Baru', $page->title);
        $this->assertSame('Visi baru institusi.', $page->content);
        $this->assertSame(['Misi pertama', 'Misi kedua', 'Misi ketiga'], $page->data['missions']);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Visi Misi Baru')
            ->assertSee('Visi baru institusi.')
            ->assertSee('Misi pertama')
            ->assertSee('Misi ketiga');
    }

    public function test_crud_program_studi_dengan_kode_unik_dan_pencarian(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.study-programs.store'), [
                'code' => 'D4-UJI',
                'name' => 'Teknologi Uji Coba',
                'degree' => 'D4',
                'department' => 'Jurusan Uji',
                'accreditation' => 'Unggul',
                'description' => 'Deskripsi program uji.',
                'icon' => 'science',
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()->where('code', 'D4-UJI')->firstOrFail();
        $this->assertTrue($program->is_active);

        $this->get(route('study-programs.index'))
            ->assertOk()
            ->assertSee('Teknologi Uji Coba');

        $this->actingAs($admin)
            ->from(route('admin.study-programs.create'))
            ->post(route('admin.study-programs.store'), [
                'code' => 'D4-UJI',
                'name' => 'Duplikat',
                'degree' => 'D4',
                'department' => 'Jurusan Uji',
            ])
            ->assertSessionHasErrors('code');

        $this->actingAs($admin)
            ->get(route('admin.study-programs.index', ['q' => 'Uji Coba']))
            ->assertOk()
            ->assertSee('Teknologi Uji Coba')
            ->assertDontSee('D3-TI');

        $this->actingAs($admin)
            ->put(route('admin.study-programs.update', $program), [
                'code' => 'D4-UJI',
                'name' => 'Teknologi Uji Diperbarui',
                'degree' => 'D4',
                'department' => 'Jurusan Uji',
                'sort_order' => 1,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertFalse($program->fresh()->is_active);

        $this->get(route('study-programs.index'))
            ->assertOk()
            ->assertDontSee('Teknologi Uji Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_paginasi_program_studi(): void
    {
        $admin = User::factory()->admin()->create();

        StudyProgram::factory()->count(11)->create();

        $this->actingAs($admin)
            ->get(route('admin.study-programs.index'))
            ->assertOk()
            ->assertViewHas('programs', fn ($programs) => $programs->count() === 10 && $programs->total() === 11)
            ->assertSee('page=2', false);
    }

    public function test_crud_fasilitas_dengan_poin_dan_gambar(): void
    {
        Storage::fake(config('filesystems.default'));
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Laboratorium Uji',
                'category' => 'Laboratorium',
                'description' => 'Laboratorium pengujian.',
                'points' => "Poin satu\nPoin dua",
                'icon' => 'science',
                'image' => $this->fakeImage('lab.png'),
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Laboratorium Uji')->firstOrFail();
        $this->assertSame(['Poin satu', 'Poin dua'], $facility->points);
        $oldImage = $facility->image;
        $this->assertNotNull($oldImage);

        $this->get(route('facilities.index'))
            ->assertOk()
            ->assertSee('Laboratorium Uji')
            ->assertSee('Poin satu');

        $this->actingAs($admin)
            ->get(route('admin.facilities.index', ['q' => 'Uji']))
            ->assertOk()
            ->assertSee('Laboratorium Uji');

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Laboratorium Diperbarui',
                'category' => 'Laboratorium',
                'description' => 'Deskripsi baru.',
                'points' => 'Poin baru',
                'image' => $this->fakeImage('lab-baru.png'),
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame(['Poin baru'], $facility->points);
        $this->assertNotSame($oldImage, $facility->image);
        Storage::disk(config('filesystems.default'))->assertMissing($oldImage);

        $newImage = $facility->image;
        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        Storage::disk(config('filesystems.default'))->assertMissing($newImage);
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_crud_testimoni(): void
    {
        Storage::fake(config('filesystems.default'));
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.testimonials.store'), [
                'quote' => 'Kutipan alumni uji coba.',
                'name' => 'Alumni Uji',
                'role' => 'Alumni 2025',
                'image_alt' => 'Foto alumni',
                'image' => $this->fakeImage('alumni.png'),
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('name', 'Alumni Uji')->firstOrFail();
        $this->assertNotNull($testimonial->image);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Alumni Uji')
            ->assertSee('Kutipan alumni uji coba.');

        $this->actingAs($admin)
            ->get(route('admin.testimonials.index', ['q' => 'Alumni Uji']))
            ->assertOk()
            ->assertSee('Alumni Uji');

        $this->actingAs($admin)
            ->put(route('admin.testimonials.update', $testimonial), [
                'quote' => 'Kutipan diperbarui.',
                'name' => 'Alumni Uji',
                'role' => 'Alumni 2026',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertSame('Kutipan diperbarui.', $testimonial->fresh()->quote);

        $this->actingAs($admin)
            ->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }

    public function test_crud_tautan_dan_footer_hanya_menampilkan_tautan_aktif(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.site-links.store'), [
                'label' => 'Portal Uji',
                'url' => 'https://contoh.test',
                'category' => 'Sistem Informasi',
                'icon' => 'link',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.site-links.index'));

        $link = SiteLink::query()->where('label', 'Portal Uji')->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Portal Uji')
            ->assertSee('https://contoh.test');

        $this->actingAs($admin)
            ->get(route('admin.site-links.index', ['q' => 'Portal Uji']))
            ->assertOk()
            ->assertSee('Portal Uji');

        $this->actingAs($admin)
            ->put(route('admin.site-links.update', $link), [
                'label' => 'Portal Uji Nonaktif',
                'url' => 'https://contoh.test/nonaktif',
                'category' => 'Sistem Informasi',
                'sort_order' => 1,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.site-links.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Portal Uji Nonaktif');

        $this->actingAs($admin)
            ->delete(route('admin.site-links.destroy', $link))
            ->assertRedirect(route('admin.site-links.index'));

        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
    }

    public function test_crud_pengguna_dan_larangan_hapus_akun_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Baru',
                'email' => 'editor.baru@example.test',
                'password' => 'rahasia-baru-123',
                'password_confirmation' => 'rahasia-baru-123',
                'role' => User::ROLE_EDITOR,
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor.baru@example.test')->firstOrFail();
        $this->assertSame(User::ROLE_EDITOR, $user->role);
        $this->assertNotSame('rahasia-baru-123', $user->password);
        $this->assertTrue(password_verify('rahasia-baru-123', $user->password));

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Duplikat',
                'email' => 'editor.baru@example.test',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
                'role' => 'superadmin',
            ])
            ->assertSessionHasErrors(['email', 'password', 'role']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'Editor Baru']))
            ->assertOk()
            ->assertSee('editor.baru@example.test');

        // Update without password keeps the existing hash.
        $oldHash = $user->password;
        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Editor Diperbarui',
                'email' => 'editor.baru@example.test',
                'password' => '',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Editor Diperbarui', $user->name);
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertSame($oldHash, $user->password);

        // Update with password replaces the hash.
        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Editor Diperbarui',
                'email' => 'editor.baru@example.test',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue(password_verify('password-baru-123', $user->fresh()->password));

        // Cannot delete own account.
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}

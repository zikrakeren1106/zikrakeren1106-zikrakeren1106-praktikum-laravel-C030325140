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
use Tests\TestCase;

class AdminModuleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.hero-slides.index'))->assertRedirect(route('login'));
    }

    public function test_editor_hanya_dapat_mengakses_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.berita.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.berita.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.create'))->assertOk();

        $adminOnlyRoutes = [
            route('admin.hero-slides.index'),
            route('admin.hero-slides.create'),
            route('admin.sambutan.edit'),
            route('admin.vision-mission.edit'),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.testimonials.index'),
            route('admin.testimonials.create'),
            route('admin.site-links.index'),
            route('admin.site-links.create'),
            route('admin.users.index'),
            route('admin.users.create'),
        ];

        foreach ($adminOnlyRoutes as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_editor_tidak_dapat_menyimpan_modul_admin(): void
    {
        $editor = User::factory()->editor()->create();
        $heroSlide = HeroSlide::factory()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $testimonial = Testimonial::factory()->create();
        $link = SiteLink::factory()->create();

        $this->actingAs($editor)->post(route('admin.hero-slides.store'), ['title' => 'Baru'])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.sambutan.update'), ['heading' => 'X', 'name' => 'Y', 'content' => 'Z'])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.vision-mission.update'), ['heading' => 'X', 'content' => 'Z'])->assertForbidden();
        $this->actingAs($editor)->post(route('admin.study-programs.store'), ['name' => 'Baru'])->assertForbidden();
        $this->actingAs($editor)->post(route('admin.facilities.store'), ['name' => 'Baru'])->assertForbidden();
        $this->actingAs($editor)->post(route('admin.testimonials.store'), ['name' => 'Baru'])->assertForbidden();
        $this->actingAs($editor)->post(route('admin.site-links.store'), ['label' => 'Baru'])->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), ['name' => 'Baru'])->assertForbidden();

        $this->actingAs($editor)->delete(route('admin.hero-slides.destroy', $heroSlide))->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.study-programs.destroy', $program))->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.facilities.destroy', $facility))->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.testimonials.destroy', $testimonial))->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.site-links.destroy', $link))->assertForbidden();

        $this->assertDatabaseHas('hero_slides', ['id' => $heroSlide->id]);
        $this->assertDatabaseHas('study_programs', ['id' => $program->id]);
        $this->assertDatabaseHas('facilities', ['id' => $facility->id]);
        $this->assertDatabaseHas('testimonials', ['id' => $testimonial->id]);
        $this->assertDatabaseHas('site_links', ['id' => $link->id]);
    }

    public function test_admin_dapat_mengakses_semua_halaman_modul(): void
    {
        $admin = User::factory()->admin()->create();

        Page::factory()->create(['slug' => 'sambutan']);
        Page::factory()->create(['slug' => 'visi-misi']);

        $routes = [
            route('admin.dashboard'),
            route('admin.hero-slides.index'),
            route('admin.hero-slides.create'),
            route('admin.sambutan.edit'),
            route('admin.vision-mission.edit'),
            route('admin.berita.index'),
            route('admin.berita.create'),
            route('admin.pengumuman.index'),
            route('admin.pengumuman.create'),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.testimonials.index'),
            route('admin.testimonials.create'),
            route('admin.site-links.index'),
            route('admin.site-links.create'),
            route('admin.users.index'),
            route('admin.users.create'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}

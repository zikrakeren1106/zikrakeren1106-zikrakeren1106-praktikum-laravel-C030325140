<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabel_dan_kolom_sesuai_prd_tersedia(): void
    {
        foreach ([
            'users',
            'posts',
            'pages',
            'study_programs',
            'facilities',
            'hero_slides',
            'testimonials',
            'site_links',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ditemukan.");
        }

        $this->assertTrue(Schema::hasColumns('users', ['role']));
        $this->assertTrue(Schema::hasColumns('posts', [
            'user_id',
            'type',
            'category',
            'title',
            'slug',
            'excerpt',
            'content',
            'image',
            'published_at',
            'views',
        ]));
        $this->assertTrue(Schema::hasColumns('pages', ['slug', 'title', 'content', 'data', 'image', 'is_published']));
        $this->assertTrue(Schema::hasColumns('study_programs', ['code', 'name', 'degree', 'department', 'accreditation', 'description', 'icon', 'sort_order', 'is_active']));
        $this->assertTrue(Schema::hasColumns('facilities', ['name', 'category', 'description', 'points', 'image', 'icon', 'sort_order', 'is_active']));
        $this->assertTrue(Schema::hasColumns('hero_slides', ['badge', 'title', 'description', 'image', 'image_alt', 'sort_order', 'is_active']));
        $this->assertTrue(Schema::hasColumns('testimonials', ['quote', 'name', 'role', 'image', 'image_alt', 'sort_order', 'is_active']));
        $this->assertTrue(Schema::hasColumns('site_links', ['label', 'url', 'category', 'icon', 'sort_order', 'is_active']));
    }

    public function test_factory_dan_relasi_model_bekerja(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->for($admin, 'author')->create();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue($post->author->is($admin));
        $this->assertCount(1, $admin->posts);

        $page = Page::factory()->create(['data' => ['missions' => ['Misi pertama']]]);
        $this->assertSame(['missions' => ['Misi pertama']], $page->fresh()->data);

        $facility = Facility::factory()->create(['points' => ['Poin pertama']]);
        $this->assertSame(['Poin pertama'], $facility->fresh()->points);

        $this->assertTrue(HeroSlide::factory()->create()->is_active);
        $this->assertTrue(StudyProgram::factory()->create()->is_active);
        $this->assertTrue(Testimonial::factory()->create()->is_active);
        $this->assertTrue(SiteLink::factory()->create()->is_active);
        $this->assertSame(Post::TYPE_ANNOUNCEMENT, Post::factory()->announcement()->create()->type);
    }

    public function test_admin_seeder_membuat_admin_dari_config_dengan_password_hash(): void
    {
        config([
            'portal.admin.email' => ' Admin@Test.Local ',
            'portal.admin.password' => 'rahasia-uji-123',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('email', 'admin@test.local')->first();

        $this->assertNotNull($admin);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertNotSame('rahasia-uji-123', $admin->password);
        $this->assertTrue(Hash::isHashed($admin->password));
        $this->assertTrue(Hash::check('rahasia-uji-123', $admin->password));
    }

    public function test_email_pengguna_dinormalisasi_ke_huruf_kecil(): void
    {
        $user = User::factory()->create(['email' => ' Pengguna@Example.COM ']);

        $this->assertSame('pengguna@example.com', $user->email);
        $this->assertDatabaseHas('users', ['email' => 'pengguna@example.com']);
    }

    public function test_admin_seeder_gagal_bila_kredensial_env_kosong(): void
    {
        config([
            'portal.admin.email' => null,
            'portal.admin.password' => null,
        ]);

        $this->expectException(RuntimeException::class);

        (new AdminUserSeeder)->run();
    }

    public function test_database_seeder_idempoten(): void
    {
        config([
            'portal.admin.email' => 'admin@test.local',
            'portal.admin.password' => 'rahasia-uji-123',
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::query()->where('email', 'admin@test.local')->count());
        $this->assertSame(3, Page::count());
        $this->assertSame(3, HeroSlide::count());
        $this->assertSame(10, StudyProgram::count());
        $this->assertSame(6, Facility::count());
        $this->assertSame(1, Testimonial::count());
        $this->assertSame(6, SiteLink::count());
        $this->assertSame(10, Post::count());
        $this->assertSame(4, Post::query()->where('type', Post::TYPE_ANNOUNCEMENT)->count());
    }
}

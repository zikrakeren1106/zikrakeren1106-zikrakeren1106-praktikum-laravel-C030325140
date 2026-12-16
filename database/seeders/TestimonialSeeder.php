<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed the alumni testimonial.
     */
    public function run(): void
    {
        Testimonial::query()->updateOrCreate(
            ['name' => 'Rahmawati Putri, A.Md.T.'],
            [
                'quote' => 'Pembelajaran berbasis praktik di bengkel dan laboratorium Poliban membuat saya langsung siap menangani proyek sistem kontrol industri sejak hari pertama bekerja.',
                'role' => 'Alumni Teknik Informatika 2024 - Software Engineer',
                'image' => 'images/alumni_portrait.jpg',
                'image_alt' => 'Rahmawati Putri, Alumni Poliban',
                'sort_order' => 1,
                'is_active' => true,
            ],
        );
    }
}

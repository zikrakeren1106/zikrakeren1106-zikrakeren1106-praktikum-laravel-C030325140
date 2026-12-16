<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Seed the footer links.
     */
    public function run(): void
    {
        $links = [
            ['label' => 'SIAKAD Mahasiswa', 'url' => '#', 'icon' => 'school'],
            ['label' => 'E-Learning Poliban', 'url' => '#', 'icon' => 'computer'],
            ['label' => 'SIMLITABMAS P3M', 'url' => '#', 'icon' => 'menu_book'],
            ['label' => 'Perpustakaan Digital', 'url' => '#', 'icon' => 'local_library'],
            ['label' => 'Tracer Study Alumni', 'url' => '#', 'icon' => 'link'],
            ['label' => 'Jurnal Ilmiah Poliban', 'url' => '#', 'icon' => 'menu_book'],
        ];

        foreach ($links as $index => $link) {
            SiteLink::query()->updateOrCreate(
                ['label' => $link['label']],
                array_merge($link, [
                    'category' => 'Sistem Informasi',
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]),
            );
        }
    }
}

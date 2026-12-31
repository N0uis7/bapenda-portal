<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            UppdSeeder::class,
            ServiceSeeder::class,
            BannerSeeder::class,
            GallerySeeder::class,
            NewsSeeder::class,
            BeritaVideoSeeder::class,
            DataPpidSeeder::class,
            ProfilePageSeeder::class,
            ComplaintSeeder::class,
            ActivityLogSeeder::class,
            PageVisitSeeder::class,
        ]);
    }
}

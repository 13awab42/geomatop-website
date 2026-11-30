<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ArticlesPageContentSeeder::class,
            ContactContentSeeder::class,
            HomePageContentSeeder::class,
            LayoutContentSeeder::class,
            RealisationsPageContentSeeder::class,
            ServicesPageContentSeeder::class,
        ]);
    }
}

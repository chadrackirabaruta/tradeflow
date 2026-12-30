<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // No default accounts. Create an administrator with php artisan tradeflow:create-admin.
        \App\Models\Category::factory(1)->create();
        \App\Models\Product::factory(5)->create();
        \App\Models\Supplier::factory(1)->create();
        \App\Models\customer::factory(1)->create();


    }
}

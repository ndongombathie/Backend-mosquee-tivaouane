<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\CategorieSeeder;
use Database\Seeders\LieuSeeder;
use Database\Seeders\EvenementSeeder;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->call([
            CategorieSeeder::class,
            LieuSeeder::class,
            EvenementSeeder::class,
            
        ]);
        $this->command->info('Database seeded successfully');

    }
}

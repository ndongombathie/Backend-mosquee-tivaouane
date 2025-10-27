<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\categorie;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        categorie::create([
            'name' => 'Espaces de prière',
        ]);
        categorie::create([
            'name' => 'Architecture',
        ]);
        categorie::create([
            'name' => 'Espaces communs',
        ]);
    }
}
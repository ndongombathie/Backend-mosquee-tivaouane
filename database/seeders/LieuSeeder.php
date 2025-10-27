<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\lieu;
use App\Models\categorie;

class LieuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories=categorie::all();
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' =>$categories[1]->id ,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[0]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[0]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[0]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[0]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[0]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[1]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[1]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[1]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[2]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[2]->id,
        ]);
        lieu::create([
            'name' => 'Salle de prière principale',
            'description' => 'Salle de prière principale',
            'image' => 'hall2.jpg',
            'categorie_id' => $categories[2]->id,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pack;
class PackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pack::insert([
            ['nom' => 'Pack10', 'nb_places' => 10, 'prix_total_indicatif' => 30000, 'created_at'
=> now(), 'updated_at' => now()],
            ['nom' => 'Pack20', 'nb_places' => 20, 'prix_total_indicatif' => 28000, 'created_at'
=> now(), 'updated_at' => now()],
            ['nom' => 'Pack30', 'nb_places' => 30, 'prix_total_indicatif' => 25000, 'created_at'
=> now(), 'updated_at' => now()],
            ['nom' => 'Pack40', 'nb_places' => 40, 'prix_total_indicatif' => 23000, 'created_at'
=> now(), 'updated_at' => now()],
            ['nom' => 'Autre', 'nb_places' => null, 'prix_total_indicatif' => null, 'created_at'
=> now(), 'updated_at' => now()],
        ]);
    }
}

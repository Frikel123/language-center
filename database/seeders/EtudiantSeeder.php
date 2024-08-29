<?php

namespace Database\Seeders;

use App\Models\Etudiant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EtudiantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    // Truncate tables if needed
    DB::table('etudiants')->truncate();
    DB::table('groupes')->truncate();
    DB::table('cours')->truncate();
    DB::table('professeurs')->truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    
    // Seed new data
    \App\Models\Professeur::factory()->count(10)->create();
    \App\Models\Groupe::factory()->count(10)->create();
    \App\Models\Cours::factory()->count(10)->create();
    \App\Models\Etudiant::factory()->count(50)->create();
    }
}

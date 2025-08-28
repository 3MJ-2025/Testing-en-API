<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bebida;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Bebida::factory(20)->create();
        Bebida::factory(3)->create([
            'tipo' => 'gaseosa',
            'marca' => 'coca-cola'
        ]);
        Bebida::factory(20)->create([
            'deleted_at' => now()
        ]);




        
    }
}

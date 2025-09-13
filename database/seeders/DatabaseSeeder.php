<?php

namespace Database\Seeders;

use App\Models\Prueba;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void 
    {
        $this->call([ #Si queremos ejecutar mas de un seeder debemos hacer un array, por lo contrario no hace falta.
            PruebaSeeder::class, // Te permite crear registros definidos por vos automáticamente junto con la migración, hay que indicárselo con la flag --seed
        ]);

    }
}

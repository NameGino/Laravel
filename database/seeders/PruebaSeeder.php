<?php

namespace Database\Seeders;

use App\Models\Prueba;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PruebaSeeder extends Seeder #No utiliza la convencion de nombres
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prueba = new Prueba();
        
        $prueba->name = 'Sample Post';
        $prueba->slug = 'sample-post';
        $prueba->content = 'This is a sample post.'; #Esto crea un registro siempre que se ejecute el seeder.
        $prueba->category = 'General';
        $prueba->published_at = now();

        $prueba->save();

        Prueba::factory(100)->create(); // Crea 100 registros aleatorios usando la factory definida en database/factories/PruebaFactory.php

    }
}

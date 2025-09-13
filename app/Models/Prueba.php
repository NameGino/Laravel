<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prueba extends Model
{
    #Puede estar vacia en caso de no necesitar personalizar el nombre del modelo. Laravel usa el nombre del modelo por convencion Prueba.php -> pruebas
    #Para usar la convencion de laravel el nombre debe estar en ingles 
    protected $table = 'posts'; #Si el nombre del modelo es distinto al de la tabla hay que especificar de esta forma que tabla queremos ocupar.

    use HasFactory;

    protected $fillable = [ #Campos que se pueden asignar masivamente
        "name",
        "slug",
        "category",
        "content",
    ];

     #protected $guarded = [ #Campos que no se pueden asignar masivamente, alternativa a fillable
     #   "id"
    #];

    protected function name(): Attribute{

        return Attribute::make(
            set: function($value){ #Funcion anonima en php, set: Cambia el valor antes de guardarlo en la base de datos #Mutador
                return strtolower($value);
            },

            get: function($value){
                return ucfirst($value); #get: Cambia el valor antes de mostrarlo en pantalla #Accesor
            }
        
        );

        /*
        return Attribute::make(
            set: fn($value) => strtolower($value) #Funcion flecha en php
        );
        */
    }

    /*
    protected $casts = [
        'published_at' => 'datetime'
    ];
    */

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime'
        ];
    }
    
    public function getRouteKeyName()
    {
        return 'slug'; #Hace que al usar rutas con modelos implicitos use el slug en lugar del id
    }
}

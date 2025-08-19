<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
//El metodo invoke se usa cuando hay un solo metodo en el controlador. 
{
    public function __invoke(){
        return view('home');
    }
}

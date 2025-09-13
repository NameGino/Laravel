<?php

use Illuminate\Support\Facades\Route;
use phpDocumentor\Reflection\Types\Null_;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SectionController;
use App\Models\Prueba;

//Inicio con controlador
Route::get('/', HomeController::class)->name("Home");
Route::get("/section", [SectionController::class, 'section']);
Route::get("/section/contacto", [SectionController::class, 'contacto']);
Route::post("/section/submitForm", [SectionController::class, 'submitForm']) -> name('section.submitForm');
Route::resource('posts', SectionController::class) 
-> names('posts') 
-> parameters(['posts' => 'post']);


<?php

use Illuminate\Support\Facades\Route;
use phpDocumentor\Reflection\Types\Null_;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SectionController;

//Inicio con controlador
Route::get('/', HomeController::class);
Route::get("/section", [SectionController::class, 'section']);
Route::get("/section/contacto", [SectionController::class, 'contacto']);
Route::post("/section/submitForm", [SectionController::class, 'submitForm']) -> name('section.submitForm');
Route::get("/section/{algo}", [SectionController::class, 'posts']);


// Ruta con mas de una variable opcional
Route::get("/section/{post}/{category?}", function ($post, $category = null){
    if ($category){
        return "Aqui se mostrara contenido de $post de la categoria $category";
    }
    return "Aqui se mostrara contenido de $post nashe";
});


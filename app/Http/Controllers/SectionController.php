<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function section() {
        return view("sections.section");
    }

    public function contacto () {
        return view("sections.contacto");
    }
    public function posts ($tipo) {
        // compact("algo") es una forma de pasar variables a la vista pero sin personalizar el nombre de la variable
        return view("sections.posts", ["algo" => $tipo]);
    }

    public function submitForm(Request $request) {
        $request->validate(['name' => 'required|string|max:3']);
        return view("sections.submitForm", ["name" => $request->name]);
    }
}


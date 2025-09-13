<?php

namespace App\Http\Controllers;

use App\Models\Prueba;
use Illuminate\Http\Request;

class SectionController extends Controller
{

    public function index () {
        // compact("algo") es una forma de pasar variables a la vista pero sin personalizar el nombre de la variable

        $posts = Prueba::paginate();

        return view("sections.posts", compact("posts"));
    }

    public function store(Request $request){
        $validated = $request->validate([
            "name" => "required|string|max:255|unique:posts,name",
            "content" => "required",
            "slug" => "required|string|max:255",
            "category" => "required|string|max:255"
        ]);

        Prueba::create($validated); #Asigna los valores del array $validated a los campos correspondientes de la tabla posts

        return redirect()->route("posts.index");
    }

    public function show(Prueba $post){ #Poner el nombre del modelo permite que laravel lo busque automaticamente
        if (!$post){
            return redirect()->route("posts.index");
        }
        return view("sections.showPost", compact("post"));
    }

    public function edit(Prueba $post){
        if (!$post){
            return redirect()->route("posts.index");
        }

        return view("sections.editPost", compact("post"));
    }

    public function update(Request $request, Prueba $post){ #Poner el nombre del modelo permite que laravel lo busque automaticamente
        if (!$post){
            return redirect()->route("posts.index");
        }

        $validated = $request->validate([
            "name" => "required|string|max:255",
            "slug" => "required|string|max:255|unique:posts,slug," . $post->id, #Regla de validacion para que el slug sea unico, pero ignorando el slug del post que se esta editando
            "content" => "required",
            "category" => "required|string|max:255"
        ]);

        $post->update($validated); #Asigna los valores del array $validated a los campos correspondientes de la tabla posts

        return redirect()->route("posts.show", $post->slug)
            ->with("success", "El post ha sido actualizado correctamente!");    
    }

    public function destroy(Prueba $post){
        if (!$post){
            return redirect()->route("posts.index");
        }

        $post->delete();

        return redirect()->route("posts.index");
    }
    public function create(){
        return view("sections.createPost");
    }
}


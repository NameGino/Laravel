<x-app title="Editar Post">
    <br>
    <a class="text-blue-500 hover:underline m-4 bg-gray-100 p-2 rounded-md" href="{{ route('posts.index') }}">Volver a posts</a>
    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="m-4">
            <label for="name" class="block">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ old('name', $post->name) }}" class="border p-2 w-100">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="m-4">
            <label for="slug" class="block">Slug:</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}" class="border p-2 w-100">
            @error('slug')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="m-4">
            <label for="category" class="block">Categoría:</label>
            <input type="text" name="category" id="category" value="{{ old('category', $post->category) }}" class="border p-2 w-100">
            @error('category')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="m-4">
            <label for="content" class="block">Contenido:</label>
            <textarea name="content" id="content" class="border p-2 w-100">{{ old('content', $post->content) }}</textarea>
            @error('content')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="m-4">
            <button type="submit" class="bg-blue-500 text-white p-2 rounded hover:transform hover:scale-105">Actualizar Post</button>
        </div>
    </form>
</x-app>
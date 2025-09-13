<x-app title="Post Details">
    <br>
    <a class="text-blue-500 hover:underline m-4 bg-gray-100 p-2 rounded-md" href="{{ route('posts.index') }}">Volver a posts</a>
    <h1 class="text-2xl font-bold m-4">{{ $post->name }}</h1>
    <p class="m-4">Slug: {{ $post->slug }}</p>
    <p class="m-4">Categoría: {{ $post->category }}</p>
    <p class="m-4 w-300">{{ $post->content }}</p>
    <a class="text-blue-500 hover:underline m-4 bg-gray-100 p-2 rounded-md" href="{{route('posts.edit', $post)}}">Editar este post</a>
    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="m-4">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-500 text-white p-2 rounded hover:transform hover:scale-105">Eliminar este post</button>
    </form>
</x-app>

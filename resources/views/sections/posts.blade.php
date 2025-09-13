<x-app title="Posts">
    <div class="flex  items-center">
        <h1 class="text-2xl font-bold m-4">Aqui se mostraran los posts...</h1>
        <a class="bg-blue-500 text-white rounded-md p-2 m-5" href="{{ route('posts.create') }}">Crear nuevo post</a>
        <a class="bg-black text-white rounded-md p-2 m-5" href="{{ route('Home') }}">Volver a inicio</a>
    </div>
    @foreach ($posts as $post)
        <ul class="list-disc pl-5 m-5">
            <li>
                <a class="bg-gray-100 rounded-md w-100 p-2" href="{{ route('posts.show', $post) }}">{{ $post->name }}</a>
            </li>
        </ul>
    @endforeach

    {{ $posts->links() }} {{-- links() genera los enlaces de paginacion --}}
</x-app>
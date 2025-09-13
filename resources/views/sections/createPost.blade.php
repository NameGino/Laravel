<x-app>
    {{-- @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative m-4 w-100" role="alert">
            <strong class="font-bold">Error!</strong>
            <ul class="mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}
    <form action="{{ route('posts.store') }}" method="POST" class="m-4">
        @csrf
        <label class="block mb-2" for="name">Nombre:</label>
        <input class="border border-gray-300 p-2 rounded-md" type="text" name="name" id="name" value="{{ old('name') }}">
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
        <label class="block mb-2" for="slug">Slug:</label>
        <input class="border border-gray-300 p-2 rounded-md" type="text" name="slug" id="slug" value="{{ old('slug') }}">
        @error('slug')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
        <label class="block mb-2" for="content">Contenido:</label>
        <textarea class="border border-gray-300 p-2 rounded-md w-50" name="content" id="content">{{ old('content') }}</textarea>
        @error('content')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
        <label class="block mb-2" for="category">Categoria:</label>
        <input class="border border-gray-300 p-2 rounded-md" type="text" name="category" id="category" value="{{ old('category') }}">
        @error('category')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
        <br>
        <button class="bg-blue-500 text-white rounded-md p-2 m-5" type="submit">Crear post</button>
    </form>
</x-app>
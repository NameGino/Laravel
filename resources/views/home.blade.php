<x-app title="Home">
    <h1> Probando Laravel 12</h1>
    <x-alerts type="danger" class="p-4">
        <x-slot name="title"> Alerta anashe: </x-slot>
        Esta es una alerta del tipo anashe
    </x-alerts>
    <x-alert2 type="success" class="p-4">
        <x-slot name="title"> Alerta 2: </x-slot>
        Esta es una alerta del tipo 2
    </x-alert2>
    <a class="bg-blue-500 text-white rounded-md p-2 m-5" href="{{ route('posts.index') }}">Lista de posts</a>
</x-app>
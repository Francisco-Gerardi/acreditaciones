<x-app-layout>
    <x-slot name="header">
        <h1 class="h3 mb-0">Nuevo evento</h1>
    </x-slot>

    <div class="container">
        @include('partials.alerts')
        <div class="bg-white border rounded-2 p-4">
            <form method="POST" action="{{ route('eventos.store') }}">
                @include('eventos.form')
            </form>
        </div>
    </div>
</x-app-layout>

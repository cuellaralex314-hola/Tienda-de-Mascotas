@extends('layouts.app')

@section('title', 'Listado de Mascotas')

@section('content')

<div class="bg-white rounded-xl shadow overflow-hidden">

    <table class="w-full border-collapse">

        <thead>
            <tr class="bg-slate-800 text-white">
                <th class="px-4 py-3 text-left">ID</th>
                <th class="px-4 py-3 text-left">Nombre</th>
                <th class="px-4 py-3 text-left">Especie</th>
                <th class="px-4 py-3 text-left">Edad</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pets as $pet)
            <tr class="border-b hover:bg-gray-100 transition">
                <td class="px-4 py-3">{{ $pet->id }}</td>
                <td class="px-4 py-3 font-semibold">{{ $pet->name }}</td>
                <td class="px-4 py-3">{{ $pet->species }}</td>
                <td class="px-4 py-3">{{ $pet->age }} años</td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

<div class="mt-6">
    {{ $pets->links() }}
</div>

<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" action="{{ route('pets.index') }}" class="flex gap-3 items-center">

        <label class="font-semibold text-slate-800">
            Filtrar:
        </label>

        <input
            type="text"
            name="buscar"
            placeholder="Especie (Ej. Gato)"
            value="{{ request('buscar') }}"
        >

        <button type="submit">
            Buscar
        </button>

        <a href="{{ route('pets.index') }}">
            Limpiar
        </a>

    </form>
</div>

@endsection

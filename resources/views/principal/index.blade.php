@extends('layouts.app')

@section('content')

<h1 class="mb-4">⚔️ Esgrimistes</h1>

<a href="/principal/create" class="btn btn-primary mb-3">➕ Crear esgrimista</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Arma</th>
            <th>Categoria</th>
            <th>Club</th>
            <th>Accions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($principals as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nom_cognoms }}</td>
            <td>{{ $p->arma }}</td>
            <td>{{ $p->categoria }}</td>
            <td>{{ $p->club }}</td>
            <td>
                <a href="/principal/{{ $p->id }}/edit" class="btn btn-warning btn-sm">Editar</a>

                <a href="/principal/{{ $p->id }}/pdf" class="btn btn-info btn-sm">PDF</a>

                <form action="/principal/{{ $p->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="/dashboard" class="btn btn-secondary mt-2">Volver</a>

@endsection
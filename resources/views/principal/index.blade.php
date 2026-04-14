@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Esgrimistes</h2>

    {{-- SOLO GESTOR --}}
    @if(auth()->user()->role === 'Gestor')
        <a href="/principal/create" class="btn btn-primary mb-3">Crear esgrimista</a>
    @endif

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Arma</th>
                <th>Categoria</th>
                <th>Club</th>
                <th>Edat</th>
                <th>Pes</th>
                <th>Altura</th>
                <th>Data naixement</th>
                <th>Ranking</th>
                <th>Punts</th>
                <th>Actiu</th>
                <th>Accions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($esgrimistas as $e)
            <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->nom_cognoms }}</td>
                <td>{{ $e->arma }}</td>
                <td>{{ $e->categoria }}</td>
                <td>{{ $e->club }}</td>
                <td>{{ $e->edat }}</td>
                <td>{{ $e->pes }}</td>
                <td>{{ $e->altura }}</td>
                <td>{{ \Carbon\Carbon::parse($e->data_naixement)->format('d/m/Y') }}</td>
                <td>{{ $e->ranquing_nacional }}</td>
                <td>{{ $e->punts_federacio }}</td>

                <td>
                    @if($e->actiu)
                        <span class="badge bg-success">Sí</span>
                    @else
                        <span class="badge bg-danger">No</span>
                    @endif
                </td>

                <td>
                    {{-- SIEMPRE PDF --}}
                    <a href="/principal/{{ $e->id }}/pdf" class="btn btn-info btn-sm">PDF</a>

                    {{-- SOLO GESTOR --}}
                    @if(auth()->user()->role === 'Gestor')

                        <a href="/principal/{{ $e->id }}/edit" class="btn btn-warning btn-sm">Editar</a>

                        <form action="/principal/{{ $e->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                        </form>

                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="/dashboard" class="btn btn-secondary">Volver</a>
</div>

@endsection
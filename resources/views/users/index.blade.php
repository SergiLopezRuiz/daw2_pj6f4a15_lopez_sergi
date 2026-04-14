@extends('layouts.app')

@section('content')

<h1 class="mb-4">👥 Usuaris</h1>

<a href="/users/create" class="btn btn-primary mb-3">➕ Crear usuari</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Accions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <span class="badge bg-{{ $user->role == 'Gestor' ? 'success' : 'secondary' }}">
                    {{ $user->role }}
                </span>
            </td>
            <td>
                <a href="/users/{{ $user->id }}/edit" class="btn btn-warning btn-sm">Editar</a>

                <form action="/users/{{ $user->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="/users/pdf" class="btn btn-success">📄 Descargar PDF</a>

<a href="/dashboard" class="btn btn-secondary mt-2">Volver</a>

@endsection
@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4>Editar usuario</h4>
        </div>

        <div class="card-body">
            <form method="POST" action="/users/{{ $user->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Rol</label>
                    <select name="role" class="form-select">
                        <option value="gestor" {{ $user->role == 'gestor' ? 'selected' : '' }}>Gestor</option>
                        <option value="consultor" {{ $user->role == 'consultor' ? 'selected' : '' }}>Consultor</option>
                    </select>
                </div>

                <button class="btn btn-success">Actualizar</button>
                <a href="/users" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</div>

@endsection
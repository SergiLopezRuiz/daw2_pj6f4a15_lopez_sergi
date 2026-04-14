@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4>Crear usuario</h4>
        </div>

        <div class="card-body">
            <form method="POST" action="/users">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Rol</label>
                    <select name="role" class="form-select">
                        <option value="gestor">Gestor</option>
                        <option value="consultor">Consultor</option>
                    </select>
                </div>

                <button class="btn btn-primary">Crear</button>
                <a href="/users" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</div>

@endsection
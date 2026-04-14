@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white">
            Dashboard Gestor
        </div>

        <div class="card-body text-center">

            <h1 class="mb-4">Dashboard Gestor</h1>

            <div class="mb-3">
                <strong>Usuario:</strong> {{ auth()->user()->name }}
            </div>

            <div class="mb-4">
                <strong>Rol:</strong>
                <span class="badge bg-success">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="/principal" class="btn btn-primary btn-lg">
                    Gestionar esgrimistas
                </a>

                <a href="/users" class="btn btn-secondary btn-lg">
                    Gestionar usuarios
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
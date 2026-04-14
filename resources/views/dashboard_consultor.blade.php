@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white">
            Dashboard Consultor
        </div>

        <div class="card-body text-center">

            <h1 class="mb-4">Dashboard Consultor</h1>

            <div class="mb-3">
                <strong>Usuario:</strong> {{ auth()->user()->name }}
            </div>

            <div class="mb-4">
                <strong>Rol:</strong>
                <span class="badge bg-info text-dark">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <a href="/principal" class="btn btn-primary btn-lg">
                Ver tabla principal
            </a>

        </div>
    </div>

</div>

@endsection
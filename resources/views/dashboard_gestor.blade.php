@extends('layouts.app')

@section('content')

<h1 class="mb-4">📊 Dashboard Gestor</h1>

<div class="card p-3 mb-3">
    <p><strong>Usuario:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Rol:</strong> {{ auth()->user()->role }}</p>
</div>

<a href="/principal" class="btn btn-primary mb-2">⚔️ Gestionar esgrimistas</a>
<a href="/users" class="btn btn-secondary">👥 Gestionar usuarios</a>

@endsection
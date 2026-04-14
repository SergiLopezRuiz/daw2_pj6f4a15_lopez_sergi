@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">ℹFuncionamiento de la aplicación</h2>

    <div class="card p-4">
        <p>
            Esta aplicación web permite gestionar esgrimistas mediante un sistema CRUD.
        </p>

        <p>
            Permite crear, ver, editar y eliminar esgrimistas, además de generar PDFs.
        </p>

        <p>
            Está desarrollada en Laravel con base de datos MySQL.
        </p>
    </div>

    <a href="/" class="btn btn-secondary mt-3">Volver</a>

</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container mt-4 text-center">
    <div class="alert alert-danger shadow-lg">
        <h2>❌ Error de Base de Datos</h2>
        <p>Hubo un problema al intentar conectar con la base de datos o realizar la consulta.</p>
        <p>Por favor, inténtalo de nuevo más tarde o revisa la configuración.</p>
        
        <a href="/" class="btn btn-secondary mt-3">Volver a inicio</a>
    </div>
</div>
@endsection

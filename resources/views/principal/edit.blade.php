@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Editar esgrimista</h2>

    <form method="POST" action="/principal/{{ $esgrimista->id }}">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Nom i cognoms</label>
                <input type="text" name="nom_cognoms" class="form-control" value="{{ $esgrimista->nom_cognoms }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Número llicència</label>
                <input type="text" name="num_llicencia" class="form-control" value="{{ $esgrimista->num_llicencia }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Edat</label>
                <input type="number" name="edat" class="form-control" value="{{ $esgrimista->edat }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Pes</label>
                <input type="number" name="pes" class="form-control" value="{{ $esgrimista->pes }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Altura</label>
                <input type="text" name="altura" class="form-control" value="{{ $esgrimista->altura }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Data naixement</label>
                <input type="date" name="data_naixement" class="form-control" value="{{ $esgrimista->data_naixement }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Arma</label>
                <input type="text" name="arma" class="form-control" value="{{ $esgrimista->arma }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Categoria</label>
                <input type="text" name="categoria" class="form-control" value="{{ $esgrimista->categoria }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Club</label>
                <input type="text" name="club" class="form-control" value="{{ $esgrimista->club }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Ranking nacional</label>
                <input type="number" name="ranquing_nacional" class="form-control" value="{{ $esgrimista->ranquing_nacional }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Actiu</label>
                <select name="actiu" class="form-control">
                    <option value="1" {{ $esgrimista->actiu ? 'selected' : '' }}>Sí</option>
                    <option value="0" {{ !$esgrimista->actiu ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Punts federació</label>
                <input type="number" name="punts_federacio" class="form-control" value="{{ $esgrimista->punts_federacio }}">
            </div>

        </div>

        <button class="btn btn-warning">Actualizar</button>
        <a href="/principal" class="btn btn-secondary">Volver</a>
    </form>

</div>
@endsection
@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Crear esgrimista</h2>

    <form method="POST" action="/principal">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nom i cognoms</label>
                <input type="text" name="nom_cognoms" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Número llicència</label>
                <input type="text" name="num_llicencia" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Edat</label>
                <input type="number" name="edat" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Pes</label>
                <input type="number" name="pes" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Altura</label>
                <input type="text" name="altura" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Data naixement</label>
                <input type="date" name="data_naixement" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Arma</label>
                <select name="arma" class="form-control">
                    <option>Florete</option>
                    <option>Sabre</option>
                    <option>Espasa</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Categoria</label>
                <select name="categoria" class="form-control">
                    <option>Infantil</option>
                    <option>Cadet</option>
                    <option>Senior</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Club</label>
                <input type="text" name="club" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Ranking nacional</label>
                <input type="number" name="ranquing_nacional" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Actiu</label>
                <select name="actiu" class="form-control">
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label>Punts federació</label>
                <input type="number" name="punts_federacio" class="form-control">
            </div>
        </div>

        <button class="btn btn-success">Guardar</button>
        <a href="/principal" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
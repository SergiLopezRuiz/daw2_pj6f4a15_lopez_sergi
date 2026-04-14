<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fitxa esgrimista</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .card {
            border: 1px solid black;
            padding: 20px;
            width: 100%;
        }

        .row {
            margin-bottom: 10px;
        }

        .label {
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <h1>Fitxa de l'esgrimista</h1>

    <div class="card">

        <div class="row"><span class="label">ID:</span> {{ $esgrimista->id }}</div>
        <div class="row"><span class="label">Nom i cognoms:</span> {{ $esgrimista->nom_cognoms }}</div>
        <div class="row"><span class="label">Número llicència:</span> {{ $esgrimista->num_llicencia }}</div>
        <div class="row"><span class="label">Edat:</span> {{ $esgrimista->edat }}</div>
        <div class="row"><span class="label">Pes:</span> {{ $esgrimista->pes }}</div>
        <div class="row"><span class="label">Altura:</span> {{ $esgrimista->altura }}</div>
        <div class="row"><span class="label">Data naixement:</span> {{ $esgrimista->data_naixement }}</div>
        <div class="row"><span class="label">Arma:</span> {{ $esgrimista->arma }}</div>
        <div class="row"><span class="label">Categoria:</span> {{ $esgrimista->categoria }}</div>
        <div class="row"><span class="label">Club:</span> {{ $esgrimista->club }}</div>
        <div class="row"><span class="label">Rànquing nacional:</span> {{ $esgrimista->ranquing_nacional }}</div>
        <div class="row"><span class="label">Actiu:</span> {{ $esgrimista->actiu ? 'Sí' : 'No' }}</div>
        <div class="row"><span class="label">Punts federació:</span> {{ $esgrimista->punts_federacio }}</div>

    </div>

    <div class="footer">
        Generat el: {{ date('d/m/Y H:i') }}
    </div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fitxa esgrimista</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }

        .label {
            font-weight: bold;
            width: 40%;
            background-color: #f2f2f2;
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

    <table>
        <tr>
            <td class="label">ID</td>
            <td>{{ $esgrimista->id }}</td>
        </tr>
        <tr>
            <td class="label">Nom</td>
            <td>{{ $esgrimista->nom_cognoms }}</td>
        </tr>
        <tr>
            <td class="label">Llicència</td>
            <td>{{ $esgrimista->num_llicencia }}</td>
        </tr>
        <tr>
            <td class="label">Edat</td>
            <td>{{ $esgrimista->edat }}</td>
        </tr>
        <tr>
            <td class="label">Pes</td>
            <td>{{ $esgrimista->pes }} kg</td>
        </tr>
        <tr>
            <td class="label">Altura</td>
            <td>{{ $esgrimista->altura }} m</td>
        </tr>
        <tr>
            <td class="label">Data naixement</td>
            <td>{{ $esgrimista->data_naixement }}</td>
        </tr>
        <tr>
            <td class="label">Arma</td>
            <td>{{ $esgrimista->arma }}</td>
        </tr>
        <tr>
            <td class="label">Categoria</td>
            <td>{{ $esgrimista->categoria }}</td>
        </tr>
        <tr>
            <td class="label">Club</td>
            <td>{{ $esgrimista->club }}</td>
        </tr>
        <tr>
            <td class="label">Ranking</td>
            <td>{{ $esgrimista->ranquing_nacional }}</td>
        </tr>
        <tr>
            <td class="label">Punts</td>
            <td>{{ $esgrimista->punts_federacio }}</td>
        </tr>
        <tr>
            <td class="label">Actiu</td>
            <td>{{ $esgrimista->actiu ? 'Sí' : 'No' }}</td>
        </tr>
    </table>

    <div class="footer">
        Generat el: {{ date('d/m/Y H:i') }}
    </div>

</body>
</html>
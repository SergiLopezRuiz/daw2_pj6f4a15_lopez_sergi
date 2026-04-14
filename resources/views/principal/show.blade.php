<h1>Detall esgrimista</h1>

<p><strong>ID:</strong> {{ $esgrimista->id }}</p>
<p><strong>Nom:</strong> {{ $esgrimista->nom_cognoms }}</p>
<p><strong>Llicència:</strong> {{ $esgrimista->num_llicencia }}</p>
<p><strong>Edat:</strong> {{ $esgrimista->edat }}</p>
<p><strong>Pes:</strong> {{ $esgrimista->pes }}</p>
<p><strong>Altura:</strong> {{ $esgrimista->altura }}</p>
<p><strong>Data naixement:</strong> {{ $esgrimista->data_naixement }}</p>
<p><strong>Arma:</strong> {{ $esgrimista->arma }}</p>
<p><strong>Categoria:</strong> {{ $esgrimista->categoria }}</p>
<p><strong>Club:</strong> {{ $esgrimista->club }}</p>
<p><strong>Rànquing:</strong> {{ $esgrimista->ranquing_nacional }}</p>
<p><strong>Actiu:</strong> {{ $esgrimista->actiu ? 'Sí' : 'No' }}</p>
<p><strong>Punts federació:</strong> {{ $esgrimista->punts_federacio }}</p>

<br>
<a href="/principal">Tornar</a>
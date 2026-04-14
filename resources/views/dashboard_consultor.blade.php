<div style="background: #eee; padding: 10px; margin-bottom: 20px;">
    
    <span>Usuario: {{ auth()->user()->name }}</span>

    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>

</div>

<h1>Dashboard Consultor</h1>

<p>Usuari: {{ auth()->user()->name }}</p>
<p>Rol: {{ auth()->user()->role }}</p>

<a href="/principal">Veure taula principal</a>
<br><br>
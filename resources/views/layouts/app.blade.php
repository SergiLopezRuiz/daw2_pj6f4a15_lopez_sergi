<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sport Challenge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand text-white d-flex align-items-center" href="/">
        <img src="/logo.png" width="30" class="me-2" alt="Logo">
        Sport Challenge
    </a>

    <div class="ms-auto">
        @auth
            <a href="/dashboard" class="text-white text-decoration-none me-3">Dashboard</a>
            <span class="text-info me-3">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        @else
            <a href="/login" class="btn btn-success btn-sm">Login</a>
        @endauth
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
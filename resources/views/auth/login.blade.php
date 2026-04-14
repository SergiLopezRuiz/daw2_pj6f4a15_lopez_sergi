<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<form method="POST" action="/login" class="p-4 border bg-white rounded shadow" style="width:300px;">
    @csrf

    <h3 class="mb-3 text-center">Login</h3>

    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

    <button class="btn btn-primary w-100">Entrar</button>
</form>

</body>
</html>
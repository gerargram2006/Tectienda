<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') · TecTienda</title>
    <link rel="stylesheet" href="{{ asset('css/tectienda.css') }}">
</head>
<body>
<nav>
    <a href="/resumen" class="marca">⚡ TecTienda</a>
    <span class="separador">·</span>
    <div class="nav-links">
        <a href="/resumen" class="{{ request()->is('resumen') ? 'activo' : '' }}">Tablero</a>
        <a href="/productos" class="{{ request()->is('productos*') ? 'activo' : '' }}">Productos</a>
        <a href="/integrantes" class="{{ request()->is('integrantes*') ? 'activo' : '' }}">Integrantes</a>
        @auth
            <a href="/reporte" class="{{ request()->is('reporte') ? 'activo' : '' }}">Reporte</a>
            <span class="usuario-saludo">👤 {{ Auth::user()->name }}</span>
            <form method="POST" action="/logout" class="form-logout">
                @csrf
                <button type="submit" class="btn-logout">Cerrar sesión</button>
            </form>
        @else
            <a href="/login" class="btn-login-nav {{ request()->is('login') ? 'activo' : '' }}">🔐 Iniciar sesión</a>
        @endauth
    </div>
</nav>
<main>
    @yield('contenido')
</main>
<footer>
    <div class="footer-inner">
        <span><strong>⚡ TecTienda</strong> · Plataforma Web &amp; API REST (Laravel)</span>
        <span>Contacto: 054-123456 · Gerar Rodrigo Camma Baldeon</span>
    </div>
</footer>
</body>
</html>

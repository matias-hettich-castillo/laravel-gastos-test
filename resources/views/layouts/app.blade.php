<!DOCTYPE html>
<html>
<head>
    <title>Gestor de Gastos</title>
</head>
<body>
    <nav>
        <a href="{{ route('gastos.index') }}">Inicio</a>
    </nav>

    <hr>

    @if(session('ok'))
        <p style="background:#e6ffed; padding:10px; border:1px solid #b7f5c8;">
            {{ session('ok') }}
        </p>
    @endif

    @yield('content')
</body>
</html>
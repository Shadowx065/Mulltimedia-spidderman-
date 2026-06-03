<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Historiestas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    @yield('styles')

    <style>
        /* Fondo estilo Spider-Man */
        body {
            background: radial-gradient(circle at top, #0b1b3a, #000000);
            color: white;
        }

        /* NAVBAR SPIDER-MAN */
        .navbar {
            background: linear-gradient(90deg, #000000, #0a3d91, #e62429);
            border-bottom: 3px solid #e62429;
        }

        .navbar-brand {
            font-weight: bold;
            color: #fff !important;
            text-shadow: 2px 2px 0 #c20303;
        }

        .nav-link {
            color: #fff !important;
        }

        .nav-link:hover {
            color: #e62429 !important;
        }

        /* Botón logout estilo Spider */
        .btn-danger {
            background: #e62429;
            border: none;
            font-weight: bold;
        }

        .btn-danger:hover {
            background: #b31217;
        }

        /* Alertas */
        .alert-success {
            background:     #0a3d91;
            color: white;
            border: 1px solid #e62429;
        }

        /* Contenedor */
        .container {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            🕷️ Películas SpiderVerse
        </a>

        <div class="collapse navbar-collapse">

            <ul class="navbar-nav ms-auto">

                @auth
                    <li class="nav-item">
                        <span class="nav-link">👋 {{ Auth::user()->name }}</span>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-danger ms-2"
                           href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Cerrar sesión
                        </a>

                        <!-- FORM CORREGIDO -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>

<!-- CONTENIDO -->
<div class="container">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
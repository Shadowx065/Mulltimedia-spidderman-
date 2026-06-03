@extends('layouts.app')

@section('styles')
<style>
    /* Fondo tipo Spider-Man */
    body {
        background: radial-gradient(circle at top, #0b1b3a, #000000);
    }

    /* Tarjeta principal estilo cómic */
    .welcome-card {
        background: linear-gradient(135deg, #e62429 0%, #0a3d91 50%, #000000 100%);
        color: white;
        border-radius: 14px;
        box-shadow: 0 6px 25px rgba(230, 36, 41, 0.6);
        padding: 2rem;
        border: 2px solid #e62429;
    }

    h1, h2 {
        font-weight: 800;
        text-shadow: 2px 2px 0 #000;
    }

    /* Botones estilo Spider-Man */
    .btn-rounded {
        border-radius: 50px;
        padding: 10px 20px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: bold;
    }

    .btn-outline-primary {
        border-color: #0a3d91;
        color: #0a3d91;
    }

    .btn-outline-primary:hover {
        background: #0a3d91;
        color: white;
    }

    .btn-outline-success {
        border-color: #e62429;
        color: #e62429;
    }

    .btn-outline-success:hover {
        background: #e62429;
        color: white;
    }

    .btn-outline-secondary {
        border-color: #555;
        color: #aaa;
    }

    /* Tarjetas estilo cómic */
    .feature-section {
        background: linear-gradient(145deg, #ffffff 0%, #f1f1f1 100%);
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(255, 255, 255, 0.4);
        padding: 2rem;
        transition: all 0.3s ease;
        border-top: 4px solid #e62429;
    }

    .feature-section:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 30px rgba(230, 36, 41, 0.5);
    }

    /* Iconos estilo cómic */
    .feature-icon {
        font-size: 2.5rem;
        color: #e62429;
        text-shadow: 2px 2px 0 #0a3d91;
    }

    /* Texto tipo cómic */
    p {
        color: #222;
        font-weight: 500;
    }
</style>
@endsection

@section('content')
<div class="container py-5">

    <div class="welcome-card mb-5" data-aos="fade-up">
        <h1 class="mb-3">¡Hola {{ Auth::user()->name }}! 🕷️</h1>
        <p class="lead">
            Bienvenido al panel estilo Spider-Man. Administra tus películas como si fueras un héroe de Nueva York.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4" data-aos="fade-right">
            <div class="feature-section text-center">
                <div class="feature-icon mb-3">🎬</div>
                <h4>Ver Hi</h4>
                <p>Explora tu multiverso de películas.</p>
                <a href="{{ route('peliculas.index') }}" class="btn btn-outline-primary btn-rounded">
                    Ir al Catálogo
                </a>
            </div>
        </div>

        <div class="col-md-4" data-aos="fade-up">
            <div class="feature-section text-center">
                <div class="feature-icon mb-3">➕</div>
                <h4>Agregar Película</h4>
                <p>Agrega nuevas historias al universo.</p>
                <a href="{{ route('peliculas.create') }}" class="btn btn-outline-success btn-rounded">
                    Añadir Nueva
                </a>
            </div>
        </div>

        <div class="col-md-4" data-aos="fade-left">
            <div class="feature-section text-center">
                <div class="feature-icon mb-3">📊</div>
                <h4>Comics</h4>
                <p>Enterate de lo nuevo.</p>
               <a href="{{ route('comics.index') }}"  class="btn btn-outline-success btn-rounded">Ir a Catalogo</a>
            </div>

            

        </div>

    </div>
</div>
@endsection
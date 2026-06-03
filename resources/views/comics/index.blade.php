@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="text-danger mb-0">
            🕸️ Comics de Spider-Man
        </h1>

        <a href="{{ route('comics.create') }}"
           class="btn btn-success">
            ➕ Nuevo Comic
        </a>

    </div>

    <div class="row">

        @forelse($comics as $comic)

            <div class="col-md-3 mb-4">

                <div class="card h-100 shadow border-danger">

                    <img
                        src="{{ $comic->portada }}"
                        class="card-img-top"
                        alt="{{ $comic->titulo }}"
                        style="height:350px; object-fit:cover;"
                        onerror="this.src='https://via.placeholder.com/300x450?text=Spider-Man';"
                    >

                    <div class="card-body">

                        <h5 class="card-title text-danger">
                            {{ $comic->titulo }}
                        </h5>

                        <p class="card-text">
                            {{ $comic->descripcion }}
                        </p>

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                <strong>Autor:</strong>
                                {{ $comic->autor }}
                            </li>

                            <li class="list-group-item">
                                <strong>Editorial:</strong>
                                {{ $comic->editorial }}
                            </li>

                            <li class="list-group-item">
                                <strong>Número:</strong>
                                {{ $comic->numero }}
                            </li>

                            <li class="list-group-item">
                                <strong>Año:</strong>
                                {{ $comic->anio }}
                            </li>

                        </ul>

                    </div>

                    <div class="card-footer bg-white">

                        <a href="{{ route('comics.edit', $comic->id) }}"
                           class="btn btn-primary btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('comics.destroy', $comic->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar este comic?')">
                                Eliminar
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning text-center">
                    No existen comics registrados en la base de datos.
                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection
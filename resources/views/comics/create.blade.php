@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">🕸️ Registrar Nuevo Comic</h3>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('comics.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text"
                           name="titulo"
                           class="form-control"
                           value="{{ old('titulo') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion"
                              class="form-control"
                              rows="4">{{ old('descripcion') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Autor</label>
                    <input type="text"
                           name="autor"
                           class="form-control"
                           value="{{ old('autor') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Editorial</label>
                    <input type="text"
                           name="editorial"
                           class="form-control"
                           value="{{ old('editorial') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Número</label>
                    <input type="number"
                           name="numero"
                           class="form-control"
                           value="{{ old('numero') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Año</label>
                    <input type="number"
                           name="anio"
                           class="form-control"
                           value="{{ old('anio') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Portada</label>
                    <input type="file"
                           name="portada"
                           class="form-control">
                </div>

                <div class="d-flex justify-content-between">

                    <a href="{{ route('comics.index') }}"
                       class="btn btn-secondary">
                        ← Volver
                    </a>

                    <button type="submit"
                            class="btn btn-success">
                        💾 Guardar Comic
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
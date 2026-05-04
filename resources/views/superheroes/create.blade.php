@extends('layouts.app')

@section('title', 'Registrar Superhéroe')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle-fill"></i> Registrar Nuevo Superhéroe</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="bi bi-exclamation-triangle-fill"></i> corregir los siguientes errores:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('superheroes.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre_real" class="form-label">
                            <i class="bi bi-person-fill"></i> Nombre Real <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="nombre_real"
                               id="nombre_real"
                               class="form-control @error('nombre_real') is-invalid @enderror"
                               value="{{ old('nombre_real') }}"
                               placeholder="Ej. Bruce Wayne"
                               maxlength="100"
                               required>
                        @error('nombre_real')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nombre_conocido" class="form-label">
                            <i class="bi bi-mask"></i> Nombre por el cual es conocido <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="nombre_conocido"
                               id="nombre_conocido"
                               class="form-control @error('nombre_conocido') is-invalid @enderror"
                               value="{{ old('nombre_conocido') }}"
                               placeholder="Ej. Batman"
                               maxlength="100"
                               required>
                        @error('nombre_conocido')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fotografia" class="form-label">
                            <i class="bi bi-image-fill"></i> URL de la Fotografía <span class="text-danger">*</span>
                        </label>
                        <input type="url"
                               name="fotografia"
                               id="fotografia"
                               class="form-control @error('fotografia') is-invalid @enderror"
                               value="{{ old('fotografia') }}"
                               placeholder="https://ejemplo.com/foto.jpg"
                               maxlength="500"
                               required>
                        <div class="form-text">Ingresa la URL completa de una imagen externa.</div>
                        @error('fotografia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="informacion_adicional" class="form-label">
                            <i class="bi bi-info-circle-fill"></i> Información Adicional <span class="text-danger">*</span>
                        </label>
                        <textarea name="informacion_adicional"
                                  id="informacion_adicional"
                                  class="form-control @error('informacion_adicional') is-invalid @enderror"
                                  rows="5"
                                  placeholder="Describe los poderes, historia o información adicional del superhéroe..."
                                  required>{{ old('informacion_adicional') }}</textarea>
                        @error('informacion_adicional')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save-fill"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

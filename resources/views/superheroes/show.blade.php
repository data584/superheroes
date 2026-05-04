@extends('layouts.app')

@section('title', 'Detalle del Superhéroe')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-eye-fill"></i> Detalle del Superhéroe
                </h4>
                <span class="badge bg-light text-dark">ID: {{ $superheroe->id }}</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="{{ $superheroe->fotografia }}"
                             alt="{{ $superheroe->nombre_conocido }}"
                             class="superheroe-foto-detalle img-fluid"
                             onerror="this.src='https://via.placeholder.com/300x400?text=Sin+Foto'">
                    </div>
                    <div class="col-md-8">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th width="200">
                                        <i class="bi bi-person-fill"></i> Nombre Real:
                                    </th>
                                    <td>{{ $superheroe->nombre_real }}</td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="bi bi-mask"></i> Nombre Conocido:
                                    </th>
                                    <td><strong>{{ $superheroe->nombre_conocido }}</strong></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="bi bi-link-45deg"></i> URL Fotografía:
                                    </th>
                                    <td>
                                        <a href="{{ $superheroe->fotografia }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 400px;">
                                            {{ $superheroe->fotografia }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="bi bi-info-circle-fill"></i> Información Adicional:
                                    </th>
                                    <td>{{ $superheroe->informacion_adicional }}</td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="bi bi-calendar-plus"></i> Registrado:
                                    </th>
                                    <td>{{ $superheroe->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="bi bi-calendar-check"></i> Última Actualización:
                                    </th>
                                    <td>{{ $superheroe->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <a href="{{ route('superheroes.edit', $superheroe) }}" class="btn btn-warning">
                    <i class="bi bi-pencil-fill"></i> Editar
                </a>
                <form action="{{ route('superheroes.destroy', $superheroe) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('¿Seguro que deseas eliminar este superhéroe?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash-fill"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Listado de Superhéroes')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-people-fill"></i> Listado de Superhéroes</h4>
        <a href="{{ route('superheroes.create') }}" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Superhéroe
        </a>
    </div>
    <div class="card-body">
        @if($superheroes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="80">Foto</th>
                            <th>Nombre Real</th>
                            <th>Nombre Conocido</th>
                            <th width="220" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($superheroes as $superheroe)
                            <tr>
                                <td>
                                    <img src="{{ $superheroe->fotografia }}"
                                         alt="{{ $superheroe->nombre_conocido }}"
                                         class="superheroe-foto"
                                         onerror="this.src='https://via.placeholder.com/80?text=Sin+Foto'">
                                </td>
                                <td>{{ $superheroe->nombre_real }}</td>
                                <td><strong>{{ $superheroe->nombre_conocido }}</strong></td>
                                <td class="text-center">
                                    <a href="{{ route('superheroes.show', $superheroe) }}"
                                       class="btn btn-info btn-sm text-white" title="Ver">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="{{ route('superheroes.edit', $superheroe) }}"
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('superheroes.destroy', $superheroe) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este superhéroe?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center mb-0">
                <i class="bi bi-info-circle-fill"></i>
                No hay superhéroes registrados.
                <a href="{{ route('superheroes.create') }}">Registrar el primero</a>.
            </div>
        @endif
    </div>
</div>
@endsection

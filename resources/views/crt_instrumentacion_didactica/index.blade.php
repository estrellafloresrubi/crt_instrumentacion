@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Listado de Instrumentaciones</h2>
    <a href="{{ route('instrumentacion.create') }}" class="btn btn-primary">
        Crear nuevo
    </a>
</div>

{{-- Mensaje de éxito --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Período</th>
            <th>Materia</th>
            <th>Grupo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $i)
        <tr>
            <td>{{ $i->id }}</td>
            <td>{{ $i->periodo }}</td>
            <td>{{ $i->materia }}</td>
            <td>{{ $i->grupo }}</td>
            <td>
                <a href="{{ route('instrumentacion.show', $i->id) }}" class="btn btn-info btn-sm">Ver</a>
                <a href="{{ route('instrumentacion.edit', $i->id) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('instrumentacion.destroy', $i->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection

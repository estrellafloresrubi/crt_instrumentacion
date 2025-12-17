@extends('layouts.app')

@section('content')
<h2>Editar Instrumentación</h2>

<form action="{{ route('instrumentacion.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Incluye el formulario correcto --}}
    @include('crt_instrumentacion_didactica.form')

    <button class="btn btn-primary">Actualizar</button>
</form>
@endsection

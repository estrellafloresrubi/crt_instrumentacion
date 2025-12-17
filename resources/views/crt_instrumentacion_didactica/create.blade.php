

@extends('layouts.app')
@section('content')
<h2>Crear Instrumentación</h2>
<form action="{{ route('instrumentacion.store') }}" method="POST">
@csrf
@include('crt_instrumentacion_didactica.form')
<button class="btn btn-success">Guardar</button>
</form>
@endsection
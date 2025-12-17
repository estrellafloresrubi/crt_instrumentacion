@extends('layouts.app')
@section('content')
<h2>Detalle de Instrumentación</h2>
<div class="card p-3">
<p><strong>Período:</strong> {{ $item->periodo }}</p>
<p><strong>Materia:</strong> {{ $item->materia }}</p>
<p><strong>Grupo:</strong> {{ $item->grupo }}</p>
<p><strong>Actividades de aprendizaje:</strong> {{ $item->actividades_aprendizaje }}</p>
<p><strong>Actividades de enseñanza:</strong> {{ $item->actividades_ensenanza }}</p>
<p><strong>Desarrollo de competencias:</strong> {{ $item->desarrollo_competencias }}</p>
<p><strong>Horas:</strong> {{ $item->horas }}</p>
<p><strong>No de unidad:</strong> {{ $item->no_de_unidad }}</p>
<p><strong>RFC:</strong> {{ $item->rfc }}</p>
</div>
<a href="{{ route('instrumentacion.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection
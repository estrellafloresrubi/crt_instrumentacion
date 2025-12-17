@extends('layouts.app')

@section('title', 'Dashboard')

@push('css')
<style>
    /* Estilo de Cards */
    .card-metric {
        border: none;
        border-radius: 12px;
        color: #fff;
        padding: 25px;
    }

    .bg-blue     { background: #4B7BEC; }
    .bg-purple   { background: #8854D0; }
    .bg-green    { background: #20bf6b; }
    .bg-orange   { background: #fa8231; }
    .bg-pink     { background: #eb3b5a; }

    .metric-icon {
        font-size: 45px;
        opacity: 0.3;
        position: absolute;
        right: 15px;
        top: 15px;
    }

    .quick-link-card {
        transition: 0.25s;
    }
    .quick-link-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
</style>
@endpush

@section('content')

<h1 class="mb-4">Dashboard General</h1>

{{-- MÉTRICAS PRINCIPALES --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card-metric bg-blue position-relative">
            <h4>Total de Instrumentaciones</h4>
            <h2>{{ $total ?? 0 }}</h2>
            <i class="bi bi-journal-text metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-metric bg-purple position-relative">
            <h4>Docentes Registrados</h4>
            <h2>{{ $docentes ?? 0 }}</h2>
            <i class="bi bi-people metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-metric bg-green position-relative">
            <h4>Materias</h4>
            <h2>{{ $materias ?? 0 }}</h2>
            <i class="bi bi-book metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-metric bg-orange position-relative">
            <h4>Grupos</h4>
            <h2>{{ $grupos ?? 0 }}</h2>
            <i class="bi bi-collection metric-icon"></i>
        </div>
    </div>
</div>

{{-- GRÁFICAS --}}
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Instrumentaciones por Mes
            </div>
            <div class="card-body">
                <canvas id="chartInstrumentaciones"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Distribución por Materias
            </div>
            <div class="card-body">
                <canvas id="chartMaterias"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ACCESOS RÁPIDOS --}}
<h3 class="mt-5 mb-3">Accesos Rápidos</h3>
<div class="row g-3">

    <div class="col-md-3">
        <a href="{{ route('instrumentacion.create') }}" class="text-decoration-none">
            <div class="card p-3 quick-link-card shadow-sm">
                <h5 class="mb-0"><i class="bi bi-plus-circle text-primary"></i> Nueva Instrumentación</h5>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('instrumentacion.index') }}" class="text-decoration-none">
            <div class="card p-3 quick-link-card shadow-sm">
                <h5 class="mb-0"><i class="bi bi-folder2-open text-success"></i> Ver Instrumentaciones</h5>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="#" class="text-decoration-none">
            <div class="card p-3 quick-link-card shadow-sm">
                <h5 class="mb-0"><i class="bi bi-file-earmark-pdf text-danger"></i> Generar Reporte PDF</h5>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="#" class="text-decoration-none">
            <div class="card p-3 quick-link-card shadow-sm">
                <h5 class="mb-0"><i class="bi bi-gear text-warning"></i> Configuración</h5>
            </div>
        </a>
    </div>

</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Gráfica de líneas
const ctx = document.getElementById('chartInstrumentaciones');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($meses ?? ["Enero","Feb","Mar","Abr","May","Jun"]),
        datasets: [{
            label: 'Instrumentaciones',
            data: @json($conteoMes ?? [5,10,3,7,4,8]),
            borderColor: '#4B7BEC',
            backgroundColor: 'rgba(75, 123, 236, 0.3)',
            borderWidth: 3,
            tension: 0.4
        }]
    }
});

// Gráfica de pastel
const ctx2 = document.getElementById('chartMaterias');
new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: @json($materiasLabels ?? ["Matemáticas","Física","Química"]),
        datasets: [{
            data: @json($materiasData ?? [10, 5, 8]),
            backgroundColor: ["#8854D0", "#20bf6b", "#fa8231"]
        }]
    }
});
</script>
@endpush

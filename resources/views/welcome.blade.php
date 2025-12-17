@extends('layouts.app')

@section('title', 'Bienvenido')

@push('css')
<style>
    .welcome-hero {
        background: linear-gradient(135deg, #4B7BEC, #8854D0);
        border-radius: 15px;
        padding: 40px;
        color: white;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .welcome-hero h1 {
        font-size: 42px;
        font-weight: bold;
    }

    .welcome-hero p {
        font-size: 18px;
        opacity: 0.9;
    }

    .quick-link-card {
        border-radius: 12px;
        transition: 0.25s;
    }
    .quick-link-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
</style>
@endpush

@section('content')

<div class="welcome-hero mb-5">
    <h1>Bienvenido al Sistema de Instrumentaciones</h1>
    <p>Gestiona instrumentaciones, docentes, grupos y más desde un panel moderno y eficiente.</p>
</div>

<h3 class="mb-3">Accesos Rápidos</h3>

<div class="row g-3">
    <div class="col-md-3">
        <a href="{{ route('instrumentacion.create') }}" class="text-decoration-none">
            <div class="card p-4 quick-link-card shadow-sm">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle text-primary"></i>
                    Nueva Instrumentación
                </h5>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('instrumentacion.index') }}" class="text-decoration-none">
            <div class="card p-4 quick-link-card shadow-sm">
                <h5 class="mb-0">
                    <i class="bi bi-folder2-open text-success"></i>
                    Ver Instrumentaciones
                </h5>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="#" class="text-decoration-none">
            <div class="card p-4 quick-link-card shadow-sm">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-pdf text-danger"></i>
                    Generar Reporte PDF
                </h5>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="#" class="text-decoration-none">
            <div class="card p-4 quick-link-card shadow-sm">
                <h5 class="mb-0">
                    <i class="bi bi-gear text-warning"></i>
                    Configuración
                </h5>
            </div>
        </a>
    </div>
</div>

@endsection

<!DOCTYPE html>
<title>@yield('title', 'Instrumentación Didáctica')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f7f7f7; }
.navbar-brand { font-weight: bold; }
.content-wrapper { padding: 25px; }
</style>
@stack('css')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
<div class="container-fluid">
<a class="navbar-brand" href="{{ route('instrumentacion.index') }}">Instrumentación Didáctica Nuevo</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="{{ route('instrumentacion.index') }}">Lista</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('instrumentacion.create') }}">Nuevo</a></li>
</ul>
</div>
</div>
</nav>
<div class="container content-wrapper">
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif


@yield('content')
</div>
<footer class="text-center py-3 mt-4 text-muted">
<small>© {{ date('Y') }} - Sistema de Instrumentación Didáctica</small>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('js')
</body>
</html>
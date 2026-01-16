<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Campamento - Gestión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('camps.index') }}">Campamento</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('camps.index') }}">Campamentos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('registrations.index') }}">Inscripciones</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('quick.index') }}">Inscripción rápida</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('campers.index') }}">Camperos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('churches.index') }}">Iglesias</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @if(session('warn'))
    <div class="alert alert-warning">{{ session('warn') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <div class="fw-bold">Corrige lo siguiente:</div>
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

@extends('layouts.app')
@section('content')
<h4>Nueva Iglesia</h4>

<form method="POST" action="{{ route('churches.store') }}" class="card card-body">
  @csrf
  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input class="form-control" name="name" value="{{ old('name') }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Ciudad</label>
    <input class="form-control" name="city" value="{{ old('city') }}">
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-secondary" href="{{ route('churches.index') }}">Volver</a>
  </div>
</form>
@endsection

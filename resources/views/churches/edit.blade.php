@extends('layouts.app')
@section('content')
<h4>Editar Iglesia</h4>

<form method="POST" action="{{ route('churches.update',$church) }}" class="card card-body">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input class="form-control" name="name" value="{{ old('name',$church->name) }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Ciudad</label>
    <input class="form-control" name="city" value="{{ old('city',$church->city) }}">
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-primary">Actualizar</button>
    <a class="btn btn-secondary" href="{{ route('churches.index') }}">Volver</a>
  </div>
</form>
@endsection

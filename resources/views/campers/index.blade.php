@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Camperos</h4>
  <a class="btn btn-primary" href="{{ route('campers.create') }}">+ Nuevo</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-6">
    <input class="form-control" name="q" value="{{ $q }}" placeholder="Buscar: nombre, DNI o iglesia">
  </div>
  <div class="col-md-2">
    <button class="btn btn-secondary w-100">Buscar</button>
  </div>
</form>

<table class="table table-striped">
  <thead>
    <tr>
      <th>Nombre</th><th>Sexo</th><th>Nac.</th><th>Creyente</th><th>Iglesia</th><th class="text-end">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($campers as $c)
      <tr>
        <td>{{ $c->last_name }}, {{ $c->first_name }}</td>
        <td>{{ $c->sex }}</td>
        <td>{{ $c->birth_date->format('Y-m-d') }}</td>
        <td>{{ $c->believer ? 'Sí' : 'No' }}</td>
        <td>{{ $c->church?->name }}</td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="{{ route('campers.edit',$c) }}">Editar</a>
          <form class="d-inline" method="POST" action="{{ route('campers.destroy',$c) }}" onsubmit="return confirm('¿Eliminar campero?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $campers->links() }}
@endsection

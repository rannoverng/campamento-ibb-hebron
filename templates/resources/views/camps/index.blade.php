@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Campamentos</h4>
  <a class="btn btn-primary" href="{{ route('camps.create') }}">+ Nuevo</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-6">
    <input class="form-control" name="q" value="{{ $q }}" placeholder="Buscar por nombre o lugar">
  </div>
  <div class="col-md-2">
    <button class="btn btn-secondary w-100">Buscar</button>
  </div>
</form>

<table class="table table-striped">
  <thead><tr><th>Nombre</th><th>Fechas</th><th>Lugar</th><th class="text-end">Acciones</th></tr></thead>
  <tbody>
  @foreach($camps as $c)
    <tr>
      <td class="fw-semibold">{{ $c->name }}</td>
      <td>{{ $c->start_date->format('Y-m-d') }} → {{ $c->end_date->format('Y-m-d') }}</td>
      <td>{{ $c->location }}</td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('registrations.index',['camp_id'=>$c->id]) }}">Inscripciones</a>
        <a class="btn btn-sm btn-outline-success" href="{{ route('distribution.page',$c->id) }}">Equipos</a>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('camps.edit',$c) }}">Editar</a>
        <form class="d-inline" method="POST" action="{{ route('camps.destroy',$c) }}" onsubmit="return confirm('¿Eliminar campamento?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-outline-danger">Eliminar</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>

{{ $camps->links() }}
@endsection

@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Inscripciones</h4>
  <a class="btn btn-primary" href="{{ route('registrations.create',['camp_id'=>$campId]) }}">+ Nueva</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-3">
    <select class="form-select" name="camp_id">
      <option value="">— Todos los campamentos —</option>
      @foreach($camps as $c)
        <option value="{{ $c->id }}" @selected((string)$campId===(string)$c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <select class="form-select" name="status">
      <option value="">— Estado —</option>
      <option value="CONFIRMADO" @selected($status==='CONFIRMADO')>CONFIRMADO</option>
      <option value="ANULADO" @selected($status==='ANULADO')>ANULADO</option>
    </select>
  </div>
  <div class="col-md-4">
    <input class="form-control" name="q" value="{{ $q }}" placeholder="Buscar campero (nombre/DNI)">
  </div>
  <div class="col-md-2">
    <button class="btn btn-secondary w-100">Filtrar</button>
  </div>
</form>

<table class="table table-striped">
  <thead>
    <tr>
      <th>Campamento</th><th>Campero</th><th>Iglesia</th><th>Estado</th><th>Registro</th><th class="text-end">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($registrations as $r)
      <tr>
        <td>{{ $r->camp->name }}</td>
        <td>{{ $r->camper->last_name }}, {{ $r->camper->first_name }} ({{ $r->camper->sex }})</td>
        <td>{{ $r->camper->church?->name }}</td>
        <td>{{ $r->status }}</td>
        <td>{{ $r->registered_at->format('Y-m-d H:i') }}</td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="{{ route('registrations.edit',$r) }}">Editar</a>
          <form class="d-inline" method="POST" action="{{ route('registrations.destroy',$r) }}" onsubmit="return confirm('¿Eliminar inscripción?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $registrations->links() }}
@endsection

@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Iglesias</h4>
  <a class="btn btn-primary" href="{{ route('churches.create') }}">+ Nueva</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-6">
    <input class="form-control" name="q" value="{{ $q }}" placeholder="Buscar por nombre o ciudad">
  </div>
  <div class="col-md-2">
    <button class="btn btn-secondary w-100">Buscar</button>
  </div>
</form>

<table class="table table-striped">
  <thead><tr><th>Nombre</th><th>Ciudad</th><th class="text-end">Acciones</th></tr></thead>
  <tbody>
    @foreach($churches as $c)
      <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->city }}</td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="{{ route('churches.edit',$c) }}">Editar</a>
          <form class="d-inline" method="POST" action="{{ route('churches.destroy',$c) }}" onsubmit="return confirm('¿Eliminar iglesia?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $churches->links() }}
@endsection

@extends('layouts.app')
@section('content')
<h4>Editar Campero</h4>

<form method="POST" action="{{ route('campers.update',$camper) }}" class="card card-body">
  @csrf @method('PUT')
  @include('campers.form', ['camper' => $camper])
  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">Actualizar</button>
    <a class="btn btn-secondary" href="{{ route('campers.index') }}">Volver</a>
  </div>
</form>
@endsection

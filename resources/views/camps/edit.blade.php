@extends('layouts.app')
@section('content')
<h4>Editar Campamento</h4>

<form method="POST" action="{{ route('camps.update',$camp) }}" class="card card-body">
  @csrf @method('PUT')
  @include('camps.form', ['camp' => $camp])
  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">Actualizar</button>
    <a class="btn btn-secondary" href="{{ route('camps.index') }}">Volver</a>
  </div>
</form>
@endsection

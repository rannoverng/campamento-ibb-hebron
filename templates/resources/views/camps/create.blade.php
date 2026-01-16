@extends('layouts.app')
@section('content')
<h4>Nuevo Campamento</h4>

<form method="POST" action="{{ route('camps.store') }}" class="card card-body">
  @csrf
  @include('camps.form', ['camp' => null])
  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-secondary" href="{{ route('camps.index') }}">Volver</a>
  </div>
</form>
@endsection

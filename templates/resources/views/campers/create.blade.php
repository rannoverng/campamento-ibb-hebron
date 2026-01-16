@extends('layouts.app')
@section('content')
<h4>Nuevo Campero</h4>

<form method="POST" action="{{ route('campers.store') }}" class="card card-body">
  @csrf
  @include('campers.form', ['camper' => null])
  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-secondary" href="{{ route('campers.index') }}">Volver</a>
  </div>
</form>
@endsection

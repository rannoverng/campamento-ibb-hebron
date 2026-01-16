@extends('layouts.app')
@section('content')
<h4>Nueva Inscripción</h4>

<form method="POST" action="{{ route('registrations.store') }}" class="card card-body">
  @csrf
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Campamento</label>
      <select class="form-select" name="camp_id" required>
        @foreach($camps as $c)
          <option value="{{ $c->id }}" @selected((string)old('camp_id',$defaultCampId)===(string)$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label">Campero</label>
      <select class="form-select" id="camper_id" name="camper_id" required style="width:100%"></select>
      <div class="form-text">Escribe 2+ letras: DNI, nombre, apellido o iglesia.</div>
    </div>

    <div class="col-md-4">
      <label class="form-label">Estado</label>
      <select class="form-select" name="status" required>
        <option value="CONFIRMADO" @selected(old('status','CONFIRMADO')==='CONFIRMADO')>CONFIRMADO</option>
        <option value="ANULADO" @selected(old('status')==='ANULADO')>ANULADO</option>
      </select>
    </div>
  </div>

  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-secondary" href="{{ route('registrations.index') }}">Volver</a>
  </div>
</form>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function() {
  $('#camper_id').select2({
    placeholder: 'Buscar campero...',
    allowClear: true,
    ajax: {
      url: "{{ route('api.campers.search') }}",
      dataType: 'json',
      delay: 200,
      data: function (params) { return { q: params.term || '', page: params.page || 1 }; },
      processResults: function (data, params) {
        params.page = params.page || 1;
        return { results: data.results, pagination: data.pagination };
      },
      cache: true
    },
    minimumInputLength: 2,
    width: 'resolve'
  });
});
</script>
@endpush

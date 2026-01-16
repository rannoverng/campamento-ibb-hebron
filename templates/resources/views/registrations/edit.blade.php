@extends('layouts.app')
@section('content')
<h4>Editar Inscripción</h4>

<form method="POST" action="{{ route('registrations.update',$registration) }}" class="card card-body">
  @csrf @method('PUT')
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Campamento</label>
      <select class="form-select" name="camp_id" required>
        @foreach($camps as $c)
          <option value="{{ $c->id }}" @selected((string)old('camp_id',$registration->camp_id)===(string)$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label">Campero</label>
      <select class="form-select" id="camper_id" name="camper_id" required style="width:100%">
        <option value="{{ $registration->camper->id }}" selected>
          {{ $registration->camper->last_name }}, {{ $registration->camper->first_name }} ({{ $registration->camper->sex }})
          · DNI: {{ $registration->camper->dni ?? '—' }} · {{ $registration->camper->church?->name ?? '—' }}
        </option>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Estado</label>
      <select class="form-select" name="status" required>
        <option value="CONFIRMADO" @selected(old('status',$registration->status)==='CONFIRMADO')>CONFIRMADO</option>
        <option value="ANULADO" @selected(old('status',$registration->status)==='ANULADO')>ANULADO</option>
      </select>
    </div>
  </div>

  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">Actualizar</button>
    <a class="btn btn-secondary" href="{{ route('registrations.index',['camp_id'=>$registration->camp_id]) }}">Volver</a>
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

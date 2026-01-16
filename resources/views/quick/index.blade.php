@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Inscripción rápida</h4>
    <div class="text-muted">Modo cola: buscar → Enter → inscribe → siguiente</div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-8">
        <label class="form-label">Campamento</label>
        <select class="form-select" name="camp_id" required>
          @foreach($camps as $c)
            <option value="{{ $c->id }}" @selected((string)$campId===(string)$c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <button class="btn btn-secondary w-100">Cambiar campamento</button>
      </div>
    </form>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header fw-semibold">1) Buscar campero e inscribir</div>
      <div class="card-body">
        <form method="POST" action="{{ route('quick.register') }}" id="form-inscribir">
          @csrf
          <input type="hidden" name="camp_id" value="{{ $campId }}">

          <label class="form-label">Buscar (DNI / nombre / apellido / iglesia)</label>
          <select class="form-select" id="camper_search" name="camper_id" required style="width:100%"></select>

          <div class="mt-3 d-grid">
            <button class="btn btn-success btn-lg">Inscribir</button>
          </div>

          <div class="form-text mt-2">
            Tip: escanea/pega DNI. Si solo hay 1 resultado, presiona Enter.
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header fw-semibold">2) Si no existe: crear campero rápido e inscribir</div>
      <div class="card-body">
        <form method="POST" action="{{ route('quick.createAndRegister') }}">
          @csrf
          <input type="hidden" name="camp_id" value="{{ $campId }}">

          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Nombres</label>
              <input class="form-control" name="first_name" required value="{{ old('first_name') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Apellidos</label>
              <input class="form-control" name="last_name" required value="{{ old('last_name') }}">
            </div>

            <div class="col-md-4">
              <label class="form-label">DNI (opcional)</label>
              <input class="form-control" name="dni" value="{{ old('dni') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Nacimiento</label>
              <input type="date" class="form-control" name="birth_date" required value="{{ old('birth_date') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Sexo</label>
              <select class="form-select" name="sex" required>
                <option value="M" @selected(old('sex')==='M')>Varón</option>
                <option value="F" @selected(old('sex')==='F')>Mujer</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Creyente</label>
              <select class="form-select" name="believer" required>
                <option value="1" @selected(old('believer','1')==='1')>Sí</option>
                <option value="0" @selected(old('believer')==='0')>No</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Educación</label>
              <select class="form-select" name="education_level" required>
                @foreach(['PRIMARIA','SECUNDARIA','TECNICO','UNIVERSITARIO','POSGRADO','OTRO'] as $lv)
                  <option value="{{ $lv }}" @selected(old('education_level')===$lv)>{{ $lv }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Iglesia</label>
              <select class="form-select" name="church_id" required>
                @foreach($churches as $ch)
                  <option value="{{ $ch->id }}" @selected((string)old('church_id')===(string)$ch->id)>{{ $ch->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Teléfono (opcional)</label>
              <input class="form-control" name="phone" value="{{ old('phone') }}">
            </div>
          </div>

          <div class="mt-3 d-grid">
            <button class="btn btn-primary btn-lg">Crear e inscribir</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function() {
  const $s = $('#camper_search');
  let lastResults = [];

  $s.select2({
    placeholder: 'Buscar campero...',
    allowClear: true,
    ajax: {
      url: "{{ route('api.campers.search') }}",
      dataType: 'json',
      delay: 120,
      data: function (params) { return { q: params.term || '', page: params.page || 1 }; },
      processResults: function (data, params) {
        lastResults = data.results || [];
        params.page = params.page || 1;
        return { results: data.results, pagination: data.pagination };
      },
      cache: true
    },
    minimumInputLength: 2,
    width: 'resolve'
  });

  function focusSearch() {
    $s.select2('open');
    setTimeout(() => {
      const inp = document.querySelector('.select2-container--open .select2-search__field');
      if (inp) inp.focus();
    }, 50);
  }

  function clearSearch() {
    $s.val(null).trigger('change');
  }

  const shouldReset = @json((bool) session('quick_reset'));
  if (shouldReset) {
    clearSearch();
    focusSearch();
  } else {
    focusSearch();
  }

  // Enter inteligente:
  // - Si select2 está abierto y hay 1 resultado => selecciona y envía
  // - Si ya hay seleccionado => envía
  $(document).on('keydown', function(e) {
    if (e.key !== 'Enter') return;

    const focused = document.activeElement;
    const isOnCreateForm = $(focused).closest('form').attr('action') === "{{ route('quick.createAndRegister') }}";
    if (isOnCreateForm) return;

    const isSelectOpen = document.querySelector('.select2-container--open') !== null;

    if (isSelectOpen && lastResults.length === 1) {
      e.preventDefault();
      const id = lastResults[0].id;
      const opt = new Option(lastResults[0].text, id, true, true);
      $s.append(opt).trigger('change');
      $('#form-inscribir').submit();
      return;
    }

    const val = $s.val();
    if (val) {
      e.preventDefault();
      $('#form-inscribir').submit();
      return;
    }
  });
});
</script>
@endpush

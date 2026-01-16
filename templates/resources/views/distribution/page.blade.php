@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Equipos por color</h4>
    <div class="text-muted">{{ $camp->name }}</div>
  </div>
  <form method="POST" action="{{ route('distribution.run',$camp->id) }}" onsubmit="return confirm('¿Rehacer distribución? Esto borrará asignaciones previas.')">
    @csrf
    <button class="btn btn-success">Distribuir (8 Varones / 8 Mujeres)</button>
  </form>
</div>

<div class="row g-3">
  @foreach($groups as $g)
    @php
      $key = $g->sex.'-'.$g->name;
      $members = $membersByGroup->get($key, collect());
    @endphp

    <div class="col-md-6 col-lg-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between">
          <div class="fw-semibold">
            {{ $g->name }} <span class="text-muted">({{ $g->sex === 'M' ? 'Varones' : 'Mujeres' }})</span>
          </div>
          <span class="badge text-bg-secondary">{{ $members->count() }}</span>
        </div>
        <div class="card-body p-2" style="max-height: 320px; overflow:auto;">
          @if($members->count()===0)
            <div class="text-muted p-2">Sin integrantes.</div>
          @else
            <ul class="list-group list-group-flush">
              @foreach($members as $a)
                <li class="list-group-item py-2">
                  <div class="fw-semibold">{{ $a->camper->last_name }}, {{ $a->camper->first_name }}</div>
                  <div class="small text-muted">
                    {{ $a->camper->church?->name }} · Nac: {{ $a->camper->birth_date->format('Y-m-d') }}
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection

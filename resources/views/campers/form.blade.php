@php
  $levels = $levels ?? ['PRIMARIA','SECUNDARIA','TECNICO','UNIVERSITARIO','POSGRADO','OTRO'];
@endphp

<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombres</label>
    <input class="form-control" name="first_name" value="{{ old('first_name', $camper?->first_name) }}" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Apellidos</label>
    <input class="form-control" name="last_name" value="{{ old('last_name', $camper?->last_name) }}" required>
  </div>

  <div class="col-md-4">
    <label class="form-label">DNI (opcional)</label>
    <input class="form-control" name="dni" value="{{ old('dni', $camper?->dni) }}">
  </div>
  <div class="col-md-4">
    <label class="form-label">Fecha nacimiento</label>
    <input type="date" class="form-control" name="birth_date"
      value="{{ old('birth_date', $camper?->birth_date?->format('Y-m-d')) }}" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Sexo</label>
    <select class="form-select" name="sex" required>
      <option value="M" @selected(old('sex', $camper?->sex) === 'M')>Varón</option>
      <option value="F" @selected(old('sex', $camper?->sex) === 'F')>Mujer</option>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Creyente</label>
    @php $b = old('believer', $camper ? ($camper->believer ? '1' : '0') : '1'); @endphp
    <select class="form-select" name="believer" required>
      <option value="1" @selected((string)$b === '1')>Sí</option>
      <option value="0" @selected((string)$b === '0')>No</option>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Nivel de educación</label>
    <select class="form-select" name="education_level" required>
      @foreach($levels as $lv)
        <option value="{{ $lv }}" @selected(old('education_level', $camper?->education_level) === $lv)>{{ $lv }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Iglesia</label>
    <select class="form-select" name="church_id" required>
      @foreach($churches as $ch)
        <option value="{{ $ch->id }}" @selected((string)old('church_id', $camper?->church_id) === (string)$ch->id)>{{ $ch->name }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">Teléfono</label>
    <input class="form-control" name="phone" value="{{ old('phone', $camper?->phone) }}">
  </div>
  <div class="col-md-12">
    <label class="form-label">Observaciones</label>
    <textarea class="form-control" name="notes" rows="3">{{ old('notes', $camper?->notes) }}</textarea>
  </div>
</div>

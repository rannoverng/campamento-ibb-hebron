<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input class="form-control" name="name" value="{{ old('name', $camp?->name) }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Inicio</label>
    <input type="date" class="form-control" name="start_date" value="{{ old('start_date', $camp?->start_date?->format('Y-m-d')) }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Fin</label>
    <input type="date" class="form-control" name="end_date" value="{{ old('end_date', $camp?->end_date?->format('Y-m-d')) }}" required>
  </div>
  <div class="col-md-12">
    <label class="form-label">Lugar</label>
    <input class="form-control" name="location" value="{{ old('location', $camp?->location) }}">
  </div>
</div>

<div class="row">
<div class="col-md-4 mb-3">
<label>Periodo</label>
<input type="text" name="periodo" class="form-control" value="{{ old('periodo', $item->periodo ?? '') }}">
</div>
<div class="col-md-4 mb-3">
<label>Materia</label>
<input type="text" name="materia" class="form-control" value="{{ old('materia', $item->materia ?? '') }}">
</div>
<div class="col-md-4 mb-3">
<label>Grupo</label>
<input type="text" name="grupo" class="form-control" value="{{ old('grupo', $item->grupo ?? '') }}">
</div>
<div class="col-md-4 mb-3">
<label>Horas</label>
<input type="number" name="horas" class="form-control" value="{{ old('horas', $item->horas ?? '') }}">
</div>
<div class="col-md-4 mb-3">
<label>No de unidad</label>
<input type="number" name="no_de_unidad" class="form-control" value="{{ old('no_de_unidad', $item->no_de_unidad ?? '') }}">
</div>
<div class="col-md-4 mb-3">
<label>RFC</label>
<input type="text" name="rfc" class="form-control" value="{{ old('rfc', $item->rfc ?? '') }}">
</div>
</div>
<div class="mb-3">
<label>Actividades de aprendizaje</label>
<textarea name="actividades_aprendizaje" class="form-control">{{ old('actividades_aprendizaje', $item->actividades_aprendizaje ?? '') }}</textarea>
</div>
<div class="mb-3">
<label>Actividades de enseñanza</label>
<textarea name="actividades_ensenanza" class="form-control">{{ old('actividades_ensenanza', $item->actividades_ensenanza ?? '') }}</textarea>
</div>
<div class="mb-3">
<label>Desarrollo de competencias</label>
<textarea name="desarrollo_competencias" class="form-control">{{ old('desarrollo_competencias', $item->desarrollo_competencias ?? '') }}</textarea>
</div>
<div class="mb-3">
<label>Actividades de aprendizaje 1</label>
<textarea name="actividades_aprendizaje1" class="form-control">{{ old('actividades_aprendizaje1', $item->actividades_aprendizaje1 ?? '') }}</textarea>
</div>
<div class="mb-3">
<label>Actividades de enseñanza 1</label>
<textarea name="actividades_ensenanza1" class="form-control">{{ old('actividades_ensenanza1', $item->actividades_ensenanza1 ?? '') }}</textarea>
</div>
<div class="mb-3">
<label>Desarrollo de competencias 1</label>
<textarea name="desarrollo_competencias1" class="form-control">{{ old('desarrollo_competencias1', $item->desarrollo_competencias1 ?? '') }}</textarea>
</div>
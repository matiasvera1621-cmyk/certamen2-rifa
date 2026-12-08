<div class="field">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $participant->nombre) }}" required maxlength="255">
    @error('nombre')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
<div class="field">
    <label for="apellido">Apellido</label>
    <input type="text" id="apellido" name="apellido" value="{{ old('apellido', $participant->apellido) }}" required maxlength="255">
    @error('apellido')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
<div class="field">
    <label for="numero_rifa">Número de rifa</label>
    <input type="number" id="numero_rifa" name="numero_rifa" value="{{ old('numero_rifa', $participant->numero_rifa) }}"
           min="0" max="4294967295" required>
    @error('numero_rifa')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

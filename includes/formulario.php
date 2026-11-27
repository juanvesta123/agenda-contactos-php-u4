<form class="panel formulario" action="<?= escapar($accion) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= escapar(csrf()) ?>">
    <?php if (isset($id)): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
    <?php endif; ?>

    <div class="campo foto-campo">
        <?php if ($fotoActual): ?>
            <img class="retrato" src="archivos/<?= rawurlencode($fotoActual) ?>" alt="Foto actual del contacto" width="78" height="78">
        <?php endif; ?>
        <div class="campo">
            <label for="foto"><?= $fotoActual ? 'Cambiar foto' : 'Foto (obligatoria)' ?></label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                   aria-describedby="ayuda-foto"<?= $fotoActual ? '' : ' required' ?>>
            <small id="ayuda-foto">JPG, PNG o WEBP. Máximo 2 MB.</small>
        </div>
    </div>

    <div class="form-grid">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" value="<?= escapar($datos['nombre'] ?? '') ?>" maxlength="100" required>
        </div>
        <div class="campo">
            <label for="apellido">Apellido</label>
            <input id="apellido" name="apellido" value="<?= escapar($datos['apellido'] ?? '') ?>" maxlength="100" required>
        </div>
        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" value="<?= escapar($datos['telefono'] ?? '') ?>"
                   maxlength="20" pattern="\+?[0-9\(\). \-]*[0-9][0-9\(\). \-]*" required>
        </div>
        <div class="campo">
            <label for="email">Correo electrónico (opcional)</label>
            <input type="email" id="email" name="email" value="<?= escapar($datos['email'] ?? '') ?>" maxlength="120">
        </div>
        <div class="campo ancho">
            <label for="direccion">Dirección (opcional)</label>
            <input id="direccion" name="direccion" value="<?= escapar($datos['direccion'] ?? '') ?>" maxlength="255">
        </div>
        <div class="campo ancho">
            <label for="notas">Notas (opcional)</label>
            <textarea id="notas" name="notas" rows="3" maxlength="3000"><?= escapar($datos['notas'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="acciones">
        <button class="boton primario" type="submit"><?= escapar($etiquetaBoton) ?></button>
        <a class="boton" href="<?= escapar($cancelar) ?>">Cancelar</a>
    </div>
</form>

<?php
declare(strict_types=1);

require __DIR__ . '/includes/inicio.php';

$busqueda = campo($_GET, 'q');
$longitud = preg_match_all('/./us', $busqueda);
if ($longitud === false || $longitud > 100) {
    mostrarError('La búsqueda admite hasta 100 caracteres.', 400);
}
$contactos = buscarContactos(db(), $busqueda);
$mensaje = tomarAviso();
$titulo = 'Mis contactos';

require __DIR__ . '/includes/header.php';
?>
<div class="titulo-fila">
    <h1 id="titulo-contactos"><span class="libreta" aria-hidden="true"></span>Mis contactos</h1>
    <a class="boton primario" href="crear.php">+ Nuevo contacto</a>
</div>

<form class="busqueda" action="index.php" method="get">
    <div class="campo">
        <label for="buscar">Buscar contactos</label>
        <input type="search" id="buscar" name="q" value="<?= escapar($busqueda) ?>"
               placeholder="Nombre, apellido o teléfono" maxlength="100">
    </div>
    <div class="acciones">
        <button class="boton" type="submit">Buscar</button>
        <?php if ($busqueda !== ''): ?>
            <a class="limpiar" href="index.php">Limpiar</a>
        <?php endif; ?>
    </div>
</form>

<?php require __DIR__ . '/includes/aviso.php'; ?>

<?php if ($contactos): ?>
    <div class="tabla-panel">
        <table aria-labelledby="titulo-contactos">
            <colgroup><col class="col-foto"><col class="col-nombre"><col class="col-tel"><col></colgroup>
            <thead>
                <tr><th scope="col">Foto</th><th scope="col">Nombre</th><th scope="col">Teléfono</th><th scope="col">Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($contactos as $contacto): ?>
                <?php $nombreCompleto = $contacto['nombre'] . ' ' . $contacto['apellido']; ?>
                <tr>
                    <td>
                        <img class="miniatura" src="archivos/<?= rawurlencode($contacto['foto']) ?>"
                             alt="" width="40" height="40" loading="lazy">
                    </td>
                    <th scope="row"><?= escapar($nombreCompleto) ?></th>
                    <td><?= escapar($contacto['telefono']) ?></td>
                    <td>
                        <div class="acciones acciones-tabla">
                            <a class="boton chico" href="ver.php?id=<?= (int) $contacto['id'] ?>"
                               aria-label="Ver <?= escapar($nombreCompleto) ?>">Ver</a>
                            <a class="boton chico editar" href="editar.php?id=<?= (int) $contacto['id'] ?>"
                               aria-label="Editar <?= escapar($nombreCompleto) ?>">Editar</a>
                            <a class="boton chico borrar" href="eliminar.php?id=<?= (int) $contacto['id'] ?>"
                               aria-label="Eliminar <?= escapar($nombreCompleto) ?>">Eliminar</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="total"><?= count($contactos) ?> <?= count($contactos) === 1 ? 'contacto' : 'contactos' ?><?= $busqueda === '' ? ' en total' : (count($contactos) === 1 ? ' encontrado' : ' encontrados') ?></p>
<?php else: ?>
    <div class="panel vacio">
        <h2><?= $busqueda === '' ? 'Tu agenda está vacía' : 'No hay coincidencias' ?></h2>
        <p><?= $busqueda === '' ? 'Usa «Nuevo contacto» para guardar el primero.' : 'Prueba con otro nombre, apellido o teléfono.' ?></p>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

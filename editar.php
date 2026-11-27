<?php
declare(strict_types=1);

require __DIR__ . '/includes/inicio.php';

$id = idContacto($_GET);
$contacto = obtenerContacto(db(), $id);
if (!$contacto) {
    mostrarError('El contacto no existe.', 404);
}

$titulo = 'Editar contacto';
$mensaje = tomarAviso();
$datos = ($mensaje['datos'] ?? []) ?: $contacto;
$accion = 'actualizar.php';
$fotoActual = $contacto['foto'];
$etiquetaBoton = 'Guardar cambios';
$cancelar = 'ver.php?id=' . $id;

require __DIR__ . '/includes/header.php';
?>
<section class="pagina-formulario">
    <a class="volver" href="index.php">← Mis contactos</a>
    <h1>Editar contacto</h1>
    <?php require __DIR__ . '/includes/aviso.php'; ?>
    <?php require __DIR__ . '/includes/formulario.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

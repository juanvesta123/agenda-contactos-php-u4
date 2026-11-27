<?php
declare(strict_types=1);

require __DIR__ . '/includes/inicio.php';

$titulo = 'Nuevo contacto';
$mensaje = tomarAviso();
$datos = $mensaje['datos'] ?? [];
$accion = 'guardar.php';
$fotoActual = null;
$etiquetaBoton = 'Guardar contacto';
$cancelar = 'index.php';

require __DIR__ . '/includes/header.php';
?>
<section class="pagina-formulario">
    <a class="volver" href="index.php">← Mis contactos</a>
    <h1>Nuevo contacto</h1>
    <?php require __DIR__ . '/includes/aviso.php'; ?>
    <?php require __DIR__ . '/includes/formulario.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

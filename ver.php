<?php
declare(strict_types=1);

require __DIR__ . '/includes/inicio.php';

$id = idContacto($_GET);
$contacto = obtenerContacto(db(), $id);
if (!$contacto) {
    mostrarError('El contacto no existe.', 404);
}

$titulo = 'Detalle del contacto';
$mensaje = tomarAviso();
$nombre = $contacto['nombre'] . ' ' . $contacto['apellido'];
$campos = ['telefono' => 'Teléfono', 'email' => 'Correo electrónico', 'direccion' => 'Dirección', 'notas' => 'Notas'];

require __DIR__ . '/includes/header.php';
?>
<section class="pagina-formulario">
    <a class="volver" href="index.php">← Mis contactos</a>
    <h1>Detalle del contacto</h1>
    <?php require __DIR__ . '/includes/aviso.php'; ?>
    <div class="panel">
        <div class="detalle-nombre">
            <img class="retrato" src="archivos/<?= rawurlencode($contacto['foto']) ?>"
                 alt="Foto de <?= escapar($nombre) ?>" width="78" height="78">
            <h2><?= escapar($nombre) ?></h2>
        </div>
        <dl class="detalle-lista">
            <?php foreach ($campos as $campo => $etiqueta): ?>
                <?php if ($contacto[$campo] !== null && $contacto[$campo] !== ''): ?>
                    <div>
                        <dt><?= escapar($etiqueta) ?></dt>
                        <dd><?= escapar($contacto[$campo]) ?></dd>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </dl>
        <div class="acciones">
            <a class="boton editar" href="editar.php?id=<?= $id ?>">Editar contacto</a>
            <a class="boton borrar" href="eliminar.php?id=<?= $id ?>">Eliminar contacto</a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

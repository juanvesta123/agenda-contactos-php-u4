<?php
declare(strict_types=1);

require __DIR__ . '/includes/inicio.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPost();
    $id = idContacto($_POST);
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $contacto = obtenerContacto($pdo, $id, true);
        if (!$contacto) {
            $pdo->rollBack();
            mostrarError('El contacto no existe.', 404);
        }
        $consulta = $pdo->prepare('DELETE FROM contactos WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }

    retirarFoto($contacto['foto']);
    aviso('exito', 'Contacto eliminado.');
    redirigir('index.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET, POST');
    mostrarError('Esta operación requiere un formulario.', 405);
}

$id = idContacto($_GET);
$contacto = obtenerContacto(db(), $id);
if (!$contacto) {
    mostrarError('El contacto no existe.', 404);
}

$titulo = 'Eliminar contacto';
$nombre = $contacto['nombre'] . ' ' . $contacto['apellido'];

require __DIR__ . '/includes/header.php';
?>
<section class="pagina-formulario">
    <a class="volver" href="index.php">← Mis contactos</a>
    <h1>Eliminar contacto</h1>
    <div class="panel confirmacion">
        <h2>¿Eliminar a <?= escapar($nombre) ?>?</h2>
        <p>El contacto y su foto se quitarán de la agenda.</p>
        <form class="acciones" action="eliminar.php" method="post">
            <input type="hidden" name="csrf" value="<?= escapar(csrf()) ?>">
            <input type="hidden" name="id" value="<?= $id ?>">
            <a class="boton" href="ver.php?id=<?= $id ?>">Conservar contacto</a>
            <button class="boton peligro" type="submit">Sí, eliminar</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

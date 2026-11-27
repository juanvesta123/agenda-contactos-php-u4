<?php
declare(strict_types=1);

require __DIR__ . '/includes/inicio.php';

exigirPost();
$id = idContacto($_POST);
$destino = 'editar.php?id=' . $id;
[$datos, $error] = validarContacto($_POST);
if ($error) {
    aviso('error', $error, $datos);
    redirigir($destino);
}
try {
    $nueva = guardarFoto($_FILES['foto'] ?? [], false);
} catch (InvalidArgumentException $error) {
    aviso('error', $error->getMessage(), $datos);
    redirigir($destino);
}

$pdo = null;
try {
    $pdo = db();
    $pdo->beginTransaction();
    $anterior = obtenerContacto($pdo, $id, true);
    if (!$anterior) {
        $pdo->rollBack();
        retirarFoto($nueva);
        mostrarError('El contacto no existe.', 404);
    }
    $consulta = $pdo->prepare(
        'UPDATE contactos SET nombre = :nombre, apellido = :apellido, telefono = :telefono,
         foto = :foto, email = :email, direccion = :direccion, notas = :notas WHERE id = :id'
    );
    $consulta->execute(datosParaGuardar($datos) + ['foto' => $nueva ?? $anterior['foto'], 'id' => $id]);
    $pdo->commit();
} catch (Throwable $error) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    retirarFoto($nueva);
    throw $error;
}

if ($nueva) {
    retirarFoto($anterior['foto']);
}
aviso('exito', 'Contacto actualizado.');
redirigir('ver.php?id=' . $id);

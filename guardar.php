<?php
declare(strict_types=1);

require __DIR__ . '/includes/inicio.php';

exigirPost();
[$datos, $error] = validarContacto($_POST);
if ($error) {
    aviso('error', $error, $datos);
    redirigir('crear.php');
}

try {
    $foto = guardarFoto($_FILES['foto'] ?? [], true);
} catch (InvalidArgumentException $error) {
    aviso('error', $error->getMessage(), $datos);
    redirigir('crear.php');
}

try {
    $consulta = db()->prepare(
        'INSERT INTO contactos (nombre, apellido, telefono, foto, email, direccion, notas)
         VALUES (:nombre, :apellido, :telefono, :foto, :email, :direccion, :notas)'
    );
    $consulta->execute(datosParaGuardar($datos) + ['foto' => $foto]);
} catch (Throwable $error) {
    retirarFoto($foto);
    throw $error;
}

aviso('exito', 'Contacto guardado.');
redirigir('index.php');

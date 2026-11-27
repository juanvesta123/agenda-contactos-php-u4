<?php
declare(strict_types=1);

function buscarContactos(PDO $pdo, string $busqueda): array
{
    $sql = 'SELECT id, nombre, apellido, telefono, foto FROM contactos';
    $parametros = [];
    if ($busqueda !== '') {
        $sql .= " WHERE nombre LIKE :nombre ESCAPE '!' OR apellido LIKE :apellido ESCAPE '!'
                  OR telefono LIKE :telefono ESCAPE '!'";
        $termino = '%' . strtr($busqueda, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $parametros = ['nombre' => $termino, 'apellido' => $termino, 'telefono' => $termino];
    }
    $consulta = $pdo->prepare($sql . ' ORDER BY apellido, nombre, id');
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}

function obtenerContacto(PDO $pdo, int $id, bool $bloquear = false): array
{
    $sql = 'SELECT id, nombre, apellido, telefono, foto, email, direccion, notas
            FROM contactos WHERE id = :id';
    $consulta = $pdo->prepare($bloquear ? $sql . ' FOR UPDATE' : $sql);
    $consulta->execute(['id' => $id]);
    $contacto = $consulta->fetch();
    return $contacto ?: [];
}

function validarContacto(array $entrada): array
{
    $datos = [
        'nombre' => campo($entrada, 'nombre'),
        'apellido' => campo($entrada, 'apellido'),
        'telefono' => campo($entrada, 'telefono'),
        'email' => campo($entrada, 'email'),
        'direccion' => campo($entrada, 'direccion'),
        'notas' => campo($entrada, 'notas'),
    ];
    $limites = ['nombre' => 100, 'apellido' => 100, 'telefono' => 20,
                'email' => 120, 'direccion' => 255, 'notas' => 3000];
    foreach ($limites as $clave => $limite) {
        $longitud = preg_match_all('/./us', $datos[$clave]);
        if ($longitud === false || $longitud > $limite) {
            return [$datos, 'Revisa la longitud de los datos del formulario.'];
        }
    }
    if ($datos['nombre'] === '' || $datos['apellido'] === '') {
        return [$datos, 'Escribe el nombre y el apellido.'];
    }
    if (!preg_match('/^\+?[0-9(). -]+$/D', $datos['telefono']) || !preg_match('/[0-9]/', $datos['telefono'])) {
        return [$datos, 'Escribe un teléfono válido.'];
    }
    if ($datos['email'] !== '' && !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        return [$datos, 'Escribe un correo electrónico válido.'];
    }
    return [$datos, null];
}

function guardarFoto(array $foto, bool $obligatoria): ?string
{
    $estado = $foto['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($estado === UPLOAD_ERR_NO_FILE) {
        if ($obligatoria) {
            throw new InvalidArgumentException('Selecciona una foto para el contacto.');
        }
        return null;
    }
    if ($estado !== UPLOAD_ERR_OK || $foto['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('La foto debe pesar hasta 2 MB.');
    }

    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $ruta = $foto['tmp_name'];
    $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($ruta);
    $imagen = @getimagesize($ruta);
    if (!$imagen || $imagen['mime'] !== $tipo || !array_key_exists($tipo, $permitidos)) {
        throw new InvalidArgumentException('Selecciona una imagen JPG, PNG o WEBP válida.');
    }

    $nombre = bin2hex(random_bytes(16)) . '.' . $permitidos[$tipo];
    if (!move_uploaded_file($ruta, __DIR__ . '/../archivos/' . $nombre)) {
        throw new RuntimeException('No se pudo guardar la imagen.');
    }
    return $nombre;
}

function retirarFoto(?string $nombre): void
{
    if ($nombre && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $nombre)) {
        $ruta = __DIR__ . '/../archivos/' . $nombre;
        if (is_file($ruta) && !@unlink($ruta)) {
            error_log('Agenda U4: no se pudo retirar una foto anterior.');
        }
    }
}

function datosParaGuardar(array $datos): array
{
    foreach (['email', 'direccion', 'notas'] as $opcional) {
        if ($datos[$opcional] === '') {
            $datos[$opcional] = null;
        }
    }
    return $datos;
}

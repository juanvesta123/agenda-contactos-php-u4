<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/contactos.php';

ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');
header('Content-Type: text/html; charset=UTF-8');

set_exception_handler(function (Throwable $error): void {
    error_log('Agenda U4: ' . $error->getMessage());
    mostrarError('Ocurrió un problema al procesar la solicitud.', 500);
});

session_name('AGENDA_U4');
session_set_cookie_params([
    'path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

function escapar(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function campo(array $entrada, string $nombre): string
{
    $valor = $entrada[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

function redirigir(string $destino): void
{
    header('Location: ' . $destino, true, 303);
    exit;
}

function aviso(string $tipo, string $mensaje, array $datos = []): void
{
    $_SESSION['aviso'] = ['tipo' => $tipo, 'mensaje' => $mensaje, 'datos' => $datos];
}

function tomarAviso(): ?array
{
    $aviso = $_SESSION['aviso'] ?? null;
    unset($_SESSION['aviso']);
    return $aviso;
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function exigirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        mostrarError('Esta operación requiere un formulario.', 405);
    }
    $recibido = campo($_POST, 'csrf');
    if ($recibido === '' || !hash_equals(csrf(), $recibido)) {
        mostrarError('Vuelve a abrir el formulario e inténtalo otra vez.', 403);
    }
}

function idContacto(array $entrada): int
{
    $id = filter_var(campo($entrada, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        mostrarError('El contacto no existe.', 404);
    }
    return $id;
}

function mostrarError(string $mensaje, int $estado): void
{
    http_response_code($estado);
    $titulo = 'Agenda de contactos';
    require __DIR__ . '/header.php';
    echo '<h1>' . escapar($mensaje) . '</h1>';
    echo '<p class="back"><a href="index.php">Volver a mis contactos</a></p>';
    require __DIR__ . '/footer.php';
    exit;
}

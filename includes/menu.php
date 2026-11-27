<?php
$actual = basename($_SERVER['SCRIPT_NAME']);
$enCrear = in_array($actual, ['crear.php', 'guardar.php'], true);
?>
<header class="encabezado">
    <div class="barra">
        <a class="marca" href="index.php">Agenda de contactos</a>
        <nav aria-label="Menú principal">
            <a href="index.php"<?= $actual === 'index.php' ? ' aria-current="page"' : '' ?>>Mis contactos</a>
            <a href="crear.php"<?= $enCrear ? ' aria-current="page"' : '' ?>>Nuevo contacto</a>
        </nav>
    </div>
</header>

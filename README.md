# Agenda de contactos con PHP

Mini Proyecto 2 de la Unidad 4 de Programación Web.

## Integrantes

- Juan Manuel Nucamendi Díaz
- De los Santos Lopez Rubi Esmeralda
- Edson Samuel Jiménez Silvestre

## Proyecto

Agenda con PHP, MySQL o MariaDB, PDO, HTML5 y CSS. Permite crear contactos con foto, buscarlos por nombre, apellido o teléfono, ver sus datos, editarlos y eliminarlos con confirmación.

[Abrir la agenda publicada](https://agenda-contactos-jv.alwaysdata.net/agenda-unidad4/)

## Ejecución local

1. Crea una base llamada `agenda_u4` e importa `database.sql`.
2. Activa las extensiones `pdo_mysql` y `fileinfo` de PHP. Configura `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASSWORD` según tu entorno. En local, la configuración predeterminada usa `127.0.0.1:3306` y la base `agenda_u4`.
3. Da al servidor permiso de escritura en `archivos/`. Desde la carpeta del proyecto ejecuta `php -S 127.0.0.1:8000` y abre `http://127.0.0.1:8000`.

En un hosting PHP puedes usar un archivo local `config/db.local.php` que devuelva un array con las claves `host`, `port`, `name`, `user` y `password`. El archivo local está excluido de Git.

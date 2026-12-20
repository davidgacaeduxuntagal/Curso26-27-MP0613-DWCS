<?php
/*
 * 11-eventos-cabeceras/contador.php
 * GET: el número de unidades de la cesta (contenido de <span id="contador">). Lo pide el contador cuando oye
 * el evento carritoCambiado. (También se podría actualizar con un elemento hx-swap-oob en la respuesta de
 * anadir.php; aquí se usa el evento para ver cómo una parte de la página "escucha" a otra.)
 */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
require __DIR__ . '/vistas.php';

session_write_close();
echo vistaContador();

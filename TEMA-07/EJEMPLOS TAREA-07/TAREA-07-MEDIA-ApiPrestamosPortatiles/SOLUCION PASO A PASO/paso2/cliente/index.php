<?php
/*
 * cliente/index.php — Cliente web de la API de préstamos, en PHP con cURL.
 *  Es OTRA aplicación: solo habla con la API por HTTP, como lo haría una app de móvil. El token de la API se
 *  guarda en la sesión de PHP del cliente y nunca llega al navegador.
 *  Para probarlo hacen falta DOS servidores (php -S atiende una petición cada vez y el cliente llama a la API
 *  mientras atiende al navegador), cada uno en su terminal, desde la carpeta del proyecto:
 *      php -S 127.0.0.1:8000 -t public public/index.php      la API
 *      php -S 127.0.0.1:8001 -t cliente                       el cliente: http://127.0.0.1:8001
 *  Otra dirección para la API: variable de entorno API_URL (p. ej. http://localhost/prestamos/public/api/v1).
 */
declare(strict_types=1);

// cargar ApiPrestamos, la URL de la API (variable de entorno API_URL) y la función e() para escapar
require __DIR__ . '/ApiPrestamos.php';

define('API_URL', getenv('API_URL') ?: 'http://127.0.0.1:8000/api/v1');

function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// TODO: portátiles por página en el cliente

// TODO: las franjas (sesiones de clase) y errorCampo(): el error de la API para un campo del formulario

// TODO: sesión del cliente (con el token de la API), token CSRF, flash() y campo() para leer $_POST sin avisos

// TODO: el objeto ApiPrestamos lleva el token de la sesión (si se ha entrado)
$api = new ApiPrestamos(API_URL);
$conectado = true;              // provisional: de momento la API no pide token

// TODO: acciones (POST con el token CSRF): entrar y salir; al terminar, redirigir (PRG)
            // TODO: crear un préstamo: 201 → aviso con la URL nueva (Location); 422 → errores por campo y lo escrito, en la sesión; 409 → ocupado
            // TODO: anular: DELETE con If-Match = el ETag leído al confirmar (si alguien lo ha cambiado, 412)

// pedir a la API lo que se muestra (los errores, en $avisos)
$avisos = [];
$portatiles = [];
if ($conectado) {
    try {
        // TODO: el carro y la página del cliente → parámetros carro, page y per_page de la API
        $r = $api->enviar('GET', '/portatiles');
        // TODO: si el token ha caducado o ya no vale (401), se cierra la sesión del cliente
        if ($r['estado'] === 200) {
            $portatiles = $r['datos']['datos'];
            // TODO: el total (cabecera X-Total-Count) da el número de páginas
        } else {
            $avisos[] = ApiPrestamos::mensaje($r);
        }
        // TODO: mis préstamos (a la coordinación TIC, la API le da todos) y los portátiles disponibles para el formulario
        // TODO: ?anular=id: pedir ese préstamo (GET) para confirmar; su ETag va oculto en el formulario
    } catch (RuntimeException $e) {
        $avisos[] = 'No se puede conectar con la API (' . API_URL . '). ¿Está arrancada?';
    }
}

// TODO: el mensaje flash (se muestra una sola vez)
// TODO: el formulario que volvió con errores (lo escrito y el error de cada campo)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Préstamos de portátiles — IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Préstamos de portátiles <small>IES de Rodeira</small></h1>
    <!-- TODO: con sesión: nombre, rol y botón Salir (POST con el token CSRF) -->
</header>
<main>
    <!-- TODO: el mensaje flash -->
    <!-- los errores de la API -->
    <?php foreach ($avisos as $aviso): ?>
        <p class="aviso error"><?= e($aviso) ?></p>
    <?php endforeach; ?>

    <!-- TODO: sin sesión: formulario para entrar (POST con el token CSRF) -->

    <!-- TODO: confirmar la anulación: el formulario lleva el ETag del préstamo que se está viendo -->

    <section>
        <h2>Portátiles</h2>
        <!-- TODO: filtro por carro (GET) -->
        <table>
            <thead><tr><th>Código</th><th>Carro</th><th>Modelo</th><th>Estado</th></tr></thead>
            <tbody>
            <!-- una fila por portátil -->
            <?php foreach ($portatiles as $p): ?>
                <tr>
                    <td><?= e($p['codigo']) ?></td>
                    <td><?= e($p['carro']) ?></td>
                    <td><?= e($p['modelo']) ?></td>
                    <td class="estado-<?= e($p['estado']) ?>"><?= e($p['estado']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <!-- TODO: enlaces de página (el número de páginas sale de X-Total-Count) -->
    </section>

    <!-- TODO: tabla de préstamos (a la coordinación TIC, la API le da todos) -->
                        <!-- TODO: enlace para anular (primero se confirma) -->

    <!-- TODO: formulario para pedir un portátil; los errores de la API (422) salen junto a cada campo -->

</main>
</body>
</html>

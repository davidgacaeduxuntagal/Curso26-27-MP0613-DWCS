<?php
/*
 * >>> PASO 3 de 4: el cliente: SoapClient con el WSDL y el mismo classmap, la carta por categorías con el precio formateado <<<
 *
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - index.php: la página cliente (la de la empresa de reparto). Consulta la carta con SoapClient y el WSDL;
 *    con el mismo 'classmap' que el servidor, cada plato llega como un objeto Plato con sus métodos.
 *  - ?categoria=Postres muestra solo esa categoría; ?codigo=RAC01 consulta el precio de un plato.
 *  - Con un solo "php -S" no puede llamar a servicio.php del mismo servidor: ver config.php y ClienteSoapLocal.php.
 */
// tipos estrictos y ficheros comunes: constantes, funciones y la clase Plato (para el classmap)
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/Plato.php';

// TODO: leer los parámetros de la URL: la categoría elegida ('' = todas) y el código del plato a consultar

// variables de la página: categorías, carta (categoría => lista de Plato) y mensaje de error
$categorias = [];
$carta = [];
$error = '';
$cliente = null;

// pedir al servicio las categorías y los platos de cada una; si falla, un mensaje sin detalles técnicos
try {
    $cliente = crearCliente();
    // ListaCategorias llega como un objeto con la propiedad "categoria" (el nombre del elemento del XML)
    $categorias = $cliente->getCategorias()->categoria ?? [];
    // TODO: si se ha elegido una categoría, pedir solo esa (si no existe, el servicio responde con un Fault)
    $aMostrar = $categorias;
    foreach ($aMostrar as $categoria) {
        // ListaPlatos: propiedad "plato" con la lista de objetos Plato (una lista vacía no trae la propiedad)
        $carta[$categoria] = $cliente->getPlatos($categoria)->plato ?? [];
    }
} catch (SoapFault $fault) {
    // TODO: el mensaje depende de quién tiene la culpa (faultcode): mensajeDeError()
    $error = 'Ahora mismo no se puede consultar la carta. Inténtalo más tarde.';
}

// TODO: consulta del precio: validar el formato del código (3 letras y 2 cifras) y llamar a getPrecio()
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bar Baio - Carta (cliente SOAP)</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Bar Baio</h1>
    <p>La carta del bar, tal como la ve la aplicación de pedidos de la empresa de reparto: consultada por el
        servicio web SOAP del bar.</p>
</header>
<main>
    <!-- TODO: formularios GET: elegir una categoría y consultar el precio de un plato por su código -->

    <!-- mensaje de error si no se ha podido consultar la carta -->
    <?php if ($error !== ''): ?>
        <p class="mensaje error"><?= e($error) ?></p>
    <?php endif; ?>

    <!-- la carta: una tabla por categoría con el código, el plato (y si está agotado), los alérgenos y el precio -->
    <?php foreach ($carta as $categoria => $platos): ?>
        <section class="categoria">
            <h2><?= e($categoria) ?></h2>
            <table class="tabla">
                <thead>
                <tr><th>Código</th><th>Plato</th><th>Alérgenos</th><th class="num">Precio</th></tr>
                </thead>
                <tbody>
                <?php foreach ($platos as $plato): ?>
                    <tr<?= $plato->disponible ? '' : ' class="agotado"' ?>>
                        <td><?= e($plato->codigo) ?></td>
                        <td><?= e($plato->nombre) ?><?= $plato->disponible ? '' : ' <span class="etiqueta">agotado</span>' ?></td>
                        <td><?= e($plato->alergenosTexto()) ?></td>
                        <td class="num"><?= e($plato->precioFormateado()) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endforeach; ?>

    <!-- TODO: Explorar el servicio: __getFunctions(), __getTypes() y los mensajes SOAP de la última llamada -->
</main>
<footer>
    <!-- dirección del servicio que se está usando -->
    <p>Servicio: <?= e(URL_SERVICIO) ?></p>
</footer>
</body>
</html>

<?php
/*
 * >>> PASO 2 de 4: el servicio: carta.json, clase Plato, clase CartaBaio (getCategorias y getPlatos), WSDL a mano y servicio.php con SoapServer y classmap <<<
 *
 * TAREA-07 BÁSICA: La carta del Bar Baio por SOAP
 *  - index.php: la página cliente (la de la empresa de reparto). Consulta la carta con SoapClient y el WSDL;
 *    con el mismo 'classmap' que el servidor, cada plato llega como un objeto Plato con sus métodos.
 *  - ?categoria=Postres muestra solo esa categoría; ?codigo=RAC01 consulta el precio de un plato.
 *  - Con un solo "php -S" no puede llamar a servicio.php del mismo servidor: ver config.php y ClienteSoapLocal.php.
 */
// TODO: tipos estrictos y ficheros comunes: constantes, funciones y la clase Plato (para el classmap)

// TODO: leer los parámetros de la URL: la categoría elegida ('' = todas) y el código del plato a consultar

// TODO: variables de la página: categorías, carta (categoría => lista de Plato) y mensaje de error

// TODO: pedir al servicio las categorías y los platos de cada una; si falla, un mensaje sin detalles técnicos
    // TODO: si se ha elegido una categoría, pedir solo esa (si no existe, el servicio responde con un Fault)
    // TODO: el mensaje depende de quién tiene la culpa (faultcode): mensajeDeError()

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

    <!-- TODO: mensaje de error si no se ha podido consultar la carta -->

    <!-- TODO: la carta: una tabla por categoría con el código, el plato (y si está agotado), los alérgenos y el precio -->

    <!-- TODO: Explorar el servicio: __getFunctions(), __getTypes() y los mensajes SOAP de la última llamada -->
</main>
<footer>
    <!-- TODO: dirección del servicio que se está usando -->
</footer>
</body>
</html>

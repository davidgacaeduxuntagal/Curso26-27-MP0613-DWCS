<?php
/*
 * >>> PASO 2 de 4: la lista leída de datos/lista.json y pintada con htmlFila(); el alta con hx-post que añade la fila al final (beforeend) <<<
 *
 * acciones.php: atiende las peticiones que hace htmx desde index.php y responde con FRAGMENTOS de HTML (nunca con
 * la página entera); htmx los mete donde dice el elemento que ha hecho la petición (hx-target + hx-swap):
 *
 *   POST   acciones.php?accion=anadir            (producto, cantidad, unidad)  -> la fila nueva (<li>)
 *   POST   acciones.php?accion=comprar           (id, de hx-vals)              -> la fila, ya tachada
 *   DELETE acciones.php?accion=borrar&id=N       (id, de hx-vals, en la URL)   -> nada: la fila desaparece
 *   POST   acciones.php?accion=quitar-comprados                                -> todas las filas que quedan
 *
 * Cada respuesta correcta trae además, fuera de banda (hx-swap-oob), el contador y la caja de errores vacía.
 * Si algo no vale: 422 con los mensajes (400 si la petición no es ninguna de esas; 403 sin el token CSRF).
 */
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/funciones.php';

// TODO: seguridad: el token CSRF de la sesión tiene que llegar en la cabecera X-CSRF-Token (hx-headers del <body>); si no, 403

// ¿qué se pide? el método HTTP (POST o DELETE) y la acción de la URL (?accion=...)
$metodo = $_SERVER['REQUEST_METHOD'];
$accion = is_string($_GET['accion'] ?? null) ? $_GET['accion'] : '';   // ?accion[]=x no es un texto
$errores = [];
$codigo = 422;                  // el código de los errores de validación: 422 Unprocessable Content
$fragmento = '';                // el HTML que se devuelve a htmx

// TODO: leer la lista con el fichero abierto y bloqueado en exclusiva HASTA GUARDARLA (si dos pulsan a la vez, el segundo espera)
$lista = leerLista();

// hacer la acción (cada una prepara su fragmento o sus errores)
switch ("$metodo $accion") {
    // añadir: validar los tres campos y añadir el producto al final; el fragmento es su fila
    case 'POST anadir':
        $producto = textoProducto($_POST['producto'] ?? null);
        $cantidad = numeroCantidad($_POST['cantidad'] ?? null);
        $unidad = $_POST['unidad'] ?? null;
        $errores = validarAlta($producto, $cantidad, $unidad);
        if ($errores === []) {
            $nuevo = ['id' => $lista['siguienteId'], 'producto' => $producto, 'cantidad' => $cantidad,
                      'unidad' => $unidad, 'comprado' => false];
            $lista['productos'][] = $nuevo;
            $lista['siguienteId']++;
            $fragmento = htmlFila($nuevo);
        }
        break;
    // TODO: comprar: buscar el id (llega por POST, de hx-vals) y marcarlo; el fragmento es la fila, ya tachada
    // TODO: borrar: con DELETE, htmx manda los parámetros en la URL ($_GET); el fragmento se queda vacío y la fila desaparece
    // TODO: quitar los comprados: quedarse con los que faltan por comprar; el fragmento son todas sus filas
    default:                    // otra acción, otro método (GET, PUT...) o ninguna
        $errores[] = 'Petición no válida.';
        $codigo = 400;
}

// si algo no vale, responder con el código de error sin guardar nada
if ($errores !== []) {
    // TODO: los mensajes van a #errores (HX-Retarget); htmx los enseña porque responseHandling intercambia los 422
    http_response_code($codigo);    // de momento sin mensajes: por defecto, htmx no intercambia los 4xx (no cambia nada)
    exit;
}

// TODO: guardar la lista en el fichero (que sigue bloqueado desde que se leyó) y soltarlo
guardarLista($lista);

// TODO: responder: el fragmento (va al hx-target) y, fuera de banda (hx-swap-oob), el contador y la caja de errores vacía
echo $fragmento;                // el fragmento: htmx lo pone donde dicen hx-target y hx-swap

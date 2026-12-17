<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 MEDIA: El monedero de la cantina — alumno.php?id=N
 *  Ficha de un alumno: saldo, últimos movimientos y dos formularios POST (Recargar y Comprar) que se envían a
 *  esta misma página. Orden: 1) comprobar el id de la URL; 2) acción del botón pulsado: validar los campos y
 *  llamar a recargar() o comprar() (monedero.php), que hacen la transacción y lanzan excepciones; 3) si ha
 *  ido bien, redirigir (PRG); si no, preparar el mensaje de error; 4) leer los datos y escribir el HTML.
 */
declare(strict_types=1);

// incluir los ficheros de apoyo (conexión, funciones de ayuda y consultas)
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/monedero.php';

// conectar y comprobar el id de la URL: entero >= 1 de un alumno que existe; si no, al listado con un aviso
$pdo = conectar();
$id = idValido($_GET['id'] ?? null);
if ($id === null || alumno($pdo, $id) === null) {
    redirigir('index.php?error=alumno');
}

// productos para el formulario de compra, valores de los formularios (pegajosos), errores y aviso
$productos = productos($pdo);
$importeTexto = '';
$productoTexto = '';
$cantidadTexto = '1';
$errores = [];             // clave: el campo (importe, producto, cantidad) o la operación (recarga, compra)
$aviso = null;             // mensaje de "todo ha ido bien"

// mensaje después de redirigir (?ok=recarga u ?ok=compra): solo claves de la lista fija
$aviso = mensajeOk(texto($_GET['ok'] ?? null));

// acción Recargar (POST): validar el importe (de RECARGA_MIN a RECARGA_MAX, coma decimal, 2 decimales)
if (isset($_POST['recargar'])) {
    $importeTexto = texto($_POST['importe'] ?? null);
    [$importe, $error] = validarImporte($importeTexto);
    if ($error !== null) {
        $errores['importe'] = $error;
    } else {
        // recargar (transacción en monedero.php); si va bien, redirigir (PRG); si no, un mensaje claro
        try {
            recargar($pdo, $id, $importe);
            redirigir("alumno.php?id=$id&ok=recarga");       // recargar la página ya no repite la recarga
        } catch (CantinaException $e) {
            $errores['recarga'] = $e->getMessage();          // error de negocio: el mensaje es para el usuario
        } catch (Throwable $e) {
            error_log('cantina: ' . $e->getMessage());       // error técnico: al registro de errores, no a la página
            $errores['recarga'] = 'No se ha podido hacer la recarga. Inténtalo de nuevo.';
        }
    }
}

// acción Comprar (POST): validar el producto (uno de la lista) y la cantidad (de 1 a CANTIDAD_MAX)
if (isset($_POST['comprar'])) {
    $productoTexto = texto($_POST['producto'] ?? null);
    $cantidadTexto = texto($_POST['cantidad'] ?? null);
    $idProducto = idValido($productoTexto);
    if ($idProducto === null || !isset($productos[$idProducto])) {
        $errores['producto'] = 'Elige un producto de la lista';
    }
    [$cantidad, $error] = validarCantidad($cantidadTexto);
    if ($error !== null) {
        $errores['cantidad'] = $error;
    }
    if (!$errores) {
        // comprar (transacción con FOR UPDATE); cada excepción propia con su mensaje (las hijas, antes que la madre); si va bien, PRG
        try {
            comprar($pdo, $id, $idProducto, $cantidad);
            redirigir("alumno.php?id=$id&ok=compra");
        } catch (SaldoInsuficienteException $e) {
            $errores['compra'] = $e->getMessage();
            // la excepción lleva el dato: se propone recargar lo que falta (como mínimo, RECARGA_MIN)
            $importeTexto = number_format(max($e->faltan, RECARGA_MIN), 2, ',', '');
        } catch (SinStockException $e) {
            $errores['compra'] = $e->getMessage();
            if ($e->quedan > 0) {
                $cantidadTexto = (string) $e->quedan;        // se proponen las unidades que quedan
            }
        } catch (CantinaException $e) {
            $errores['compra'] = $e->getMessage();           // el alumno o el producto ya no existen
        } catch (Throwable $e) {
            error_log('cantina: ' . $e->getMessage());
            $errores['compra'] = 'No se ha podido hacer la compra. Inténtalo de nuevo.';
        }
    }
}

// datos que se muestran, leídos DESPUÉS de las acciones (así se ve el saldo real, también tras un error)
$alumno = alumno($pdo, $id);
$movimientos = movimientos($pdo, $id);

// resumen del monedero (recargado, gastado, lo que más compra) y saldo actual en el mensaje de la operación
$resumen = resumen($pdo, $id);
$favorito = favorito($pdo, $id);
if ($aviso !== null) {
    $aviso .= ': tu saldo es ahora ' . euros($alumno['saldo']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha del alumno — Monedero de la cantina</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Monedero de la cantina</h1>
    <p><a href="index.php">&larr; Volver al listado</a></p>
</header>
<main>
    <!-- nombre, curso y saldo del alumno -->
    <h2><?= e($alumno['nombre']) ?> <small>(<?= e($alumno['curso']) ?>)</small></h2>
    <p class="saldo">Saldo: <strong><?= euros($alumno['saldo']) ?></strong></p>

    <!-- aviso de que todo ha ido bien -->
    <?php if ($aviso !== null): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>

    <!-- resumen: total recargado, total gastado (número de compras) y lo que más compra -->
    <section class="resumen">
        <h3>Resumen</h3>
        <ul>
            <li>Recargado: <strong><?= euros($resumen['recarga']['total']) ?></strong>
                (<?= $resumen['recarga']['veces'] ?> recarga<?= $resumen['recarga']['veces'] === 1 ? '' : 's' ?>)</li>
            <li>Gastado: <strong><?= euros($resumen['compra']['total']) ?></strong>
                (<?= $resumen['compra']['veces'] ?> compra<?= $resumen['compra']['veces'] === 1 ? '' : 's' ?>)</li>
            <?php if ($favorito !== null): ?>
                <li>Lo que más compra: <?= e($favorito['nombre']) ?>
                    (<?= $favorito['unidades'] ?> unidad<?= (int) $favorito['unidades'] === 1 ? '' : 'es' ?>)</li>
            <?php endif; ?>
        </ul>
    </section>

    <div class="formularios">
        <section class="tarjeta">
            <h3>Recargar</h3>
            <!-- formulario Recargar (POST a esta página): importe y sus errores -->
            <form method="post" action="alumno.php?id=<?= $id ?>">
                <label for="importe">Importe (de <?= euros(RECARGA_MIN) ?> a <?= euros(RECARGA_MAX) ?>)</label>
                <input id="importe" name="importe" inputmode="decimal" placeholder="10,00" value="<?= e($importeTexto) ?>">
                <?= mensajeError($errores['importe'] ?? null) ?>
                <?= mensajeError($errores['recarga'] ?? null) ?>
                <button name="recargar">Recargar</button>
            </form>
        </section>

        <section class="tarjeta">
            <h3>Comprar</h3>
            <!-- formulario Comprar (POST a esta página): producto (select con precio y unidades o "agotado"), cantidad y errores -->
            <form method="post" action="alumno.php?id=<?= $id ?>">
                <label for="producto">Producto</label>
                <select id="producto" name="producto">
                    <option value="">Elige un producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?= $producto['id'] ?>"<?= (string) $producto['id'] === $productoTexto ? ' selected' : '' ?>>
                            <?= e($producto['nombre']) ?> (<?= euros($producto['precio']) ?>, <?= $producto['stock'] > 0 ? 'quedan ' . $producto['stock'] : 'agotado' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= mensajeError($errores['producto'] ?? null) ?>
                <label for="cantidad">Cantidad (de 1 a <?= CANTIDAD_MAX ?>)</label>
                <input id="cantidad" name="cantidad" type="number" min="1" max="<?= CANTIDAD_MAX ?>" value="<?= e($cantidadTexto) ?>">
                <?= mensajeError($errores['cantidad'] ?? null) ?>
                <?= mensajeError($errores['compra'] ?? null) ?>
                <button name="comprar">Comprar</button>
            </form>
        </section>
    </div>

    <section>
        <h3>Últimos movimientos</h3>
        <!-- últimos movimientos: fecha, concepto ("Recarga" o "2 × Zumo de naranja") e importe (+ recarga, - compra) -->
        <?php if (!$movimientos): ?>
            <p class="vacio">Todavía no hay movimientos.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Fecha</th><th>Concepto</th><th class="num">Importe</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($movimientos as $movimiento): ?>
                        <tr>
                            <td><?= fechaHora($movimiento['fecha']) ?></td>
                            <?php if ($movimiento['tipo'] === 'recarga'): ?>
                                <td>Recarga</td>
                                <td class="num recarga">+<?= euros($movimiento['importe']) ?></td>
                            <?php else: ?>
                                <td><?= $movimiento['cantidad'] ?> × <?= e($movimiento['producto']) ?></td>
                                <td class="num compra">-<?= euros($movimiento['importe']) ?></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

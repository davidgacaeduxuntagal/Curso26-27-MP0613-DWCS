<?php
/*
 * >>> PASO 6 de 6 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 AVANZADA: Entradas del salón de actos
 *  index.php — El autómata de la página (DIAGRAMA ESTADO-TRANSICION/Automata-EntradasTeatro.pdf).
 *  Una única página que se envía a sí misma por POST. El estado de la PÁGINA viaja en campos ocultos; los datos
 *  de verdad (funciones, butacas vendidas, compras) están en la base de datos y se consultan en cada petición.
 */
// incluir bd.php (acceso a la base de datos) y funciones.php (ayudas)
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/funciones.php';

// constantes del autómata: estados (ST) y eventos entrantes (EE)
const ST0 = 0;      // Carga
const ST1 = 1;      // Cartelera
const ST2 = 2;      // Butacas (el plano de la sala)
const ST3 = 3;      // Datos del comprador
const ST4 = 4;      // Compra hecha
const ST5 = 5;      // Consulta de una compra

const EE0 = 0;      // Carga (petición sin botón; también «Volver a la cartelera»)
const EE1 = 1;      // Elegir (una función)
const EE2 = 2;      // Continuar (con las butacas marcadas)
const EE3 = 3;      // Comprar
const EE4 = 4;      // Volver (al paso anterior)
const EE5 = 5;      // Consultar (una compra, con el localizador)
const EE6 = 6;      // Anular (la compra consultada)

// tabla de eventos-estados: $automata[estado][evento] = número de transición (null es ---)
$automata = [
    //       Carga     Elegir       Continuar    Comprar      Volver       Consultar    Anular
    ST0 => [EE0 => 1, EE1 => 1,    EE2 => 1,    EE3 => 1,    EE4 => 1,    EE5 => 1,    EE6 => 1],
    ST1 => [EE0 => 1, EE1 => 2,    EE2 => null, EE3 => null, EE4 => null, EE5 => 6,    EE6 => null],
    ST2 => [EE0 => 1, EE1 => null, EE2 => 3,    EE3 => null, EE4 => 5,    EE5 => null, EE6 => null],
    ST3 => [EE0 => 1, EE1 => null, EE2 => null, EE3 => 4,    EE4 => 5,    EE5 => null, EE6 => null],
    ST4 => [EE0 => 1, EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => null],
    ST5 => [EE0 => 1, EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => 7],
];

// evento(): int -> qué evento entrante ha llegado (qué botón se ha pulsado)
function evento(): int
{
    return match (true) {
        isset($_POST['elegir']) => EE1,
        isset($_POST['continuar']) => EE2,
        isset($_POST['comprar']) => EE3,
        isset($_POST['volver']) => EE4,
        isset($_POST['consultar']) => EE5,
        isset($_POST['anular']) => EE6,
        default => EE0,
    };
}

// guardar(int $estado, array $campos): void -> AC9: el estado y sus variables, en campos ocultos
function guardar(int $estado, array $campos = []): void
{
    echo '<input type="hidden" name="estado" value="', $estado, '">';
    foreach ($campos as $nombre => $valor) {
        echo '<input type="hidden" name="', e($nombre), '" value="', e($valor), '">';
    }
}

// estado y evento: el estado llega en un campo oculto (si no es un estado del autómata, ST0) y la tabla dice la transición
$estado = filter_var($_POST['estado'] ?? ST0, FILTER_VALIDATE_INT);
if ($estado === false || !isset($automata[$estado])) {
    $estado = ST0;
}
$evento = evento();
$transicion = $automata[$estado][$evento] ?? 1;      // un evento que no se espera en ese estado (---) se trata como T1
$aviso = '';
// variables de la página: la función elegida y las butacas marcadas
$funcion = null;
$butacas = [];
// variables de la página: los datos del comprador y sus errores
$nombre = '';
$email = '';
$errores = [];
// variables de la página: la compra que se muestra
$compra = null;

// AC1 y PL0 (antes de cualquier transición salvo T1): recuperar las variables del estado y comprobar que son posibles
if ($transicion !== 1) {
    $pl0 = true;
    if ($estado === ST2 || $estado === ST3) {
        // la función se vuelve a leer de la base de datos: puede haberse agotado desde que se envió la página
        $funcion = funcion(idValido($_POST['funcion'] ?? null));
        $pl0 = $funcion !== null && $funcion['futura'] && $funcion['libres'] > 0;
    }
    // en ST3, además, las butacas elegidas (las mismas reglas que al marcarlas)
    if ($pl0 && $estado === ST3) {
        $butacas = leerButacas(explode(',', entrada($_POST, 'butacas')));
        $pl0 = $butacas !== null;
    }
    // en ST5, la compra: el localizador y el correo tienen que seguir siendo los de una compra
    if ($pl0 && $estado === ST5) {
        $compra = compraDeLocalizador(entrada($_POST, 'localizador'), entrada($_POST, 'email'));
        $pl0 = $compra !== null;
    }
    if (!$pl0) {
        $transicion = 1;
        $aviso = 'La función ya no está a la venta o los datos recibidos no son válidos.';
    }
}

// las transiciones: un case por transición de la tabla
switch ($transicion) {
    // T2: ST1 + Elegir. Antes: AC2 (leer la función). PL1 existe, PL2 está a la venta
    case 2:
        $funcion = funcion(idValido($_POST['elegir'] ?? null));
        $pl1 = $funcion !== null;
        $pl2 = $pl1 && $funcion['futura'] && $funcion['libres'] > 0;
        if (!$pl1) {
            $estado = ST1;
            $aviso = 'Esa función no existe.';
        } elseif (!$pl2) {
            $estado = ST1;
            $aviso = '«' . $funcion['obra'] . '» ya no está a la venta.';
        } else {
            $estado = ST2;
        }
        break;

    // T3: ST2 + Continuar. Antes: AC3 (leer las butacas marcadas). PL3 selección válida, PL4 todas libres
    case 3:
        $butacas = leerButacas($_POST['butacas'] ?? null);
        $pl3 = $butacas !== null;
        $pl4 = $pl3 && array_intersect($butacas, butacasOcupadas($funcion['id'])) === [];
        if (!$pl3) {
            $butacas = [];
            $aviso = 'Marca entre 1 y ' . MAX_ENTRADAS . ' butacas de la sala.';
        } elseif (!$pl4) {
            $butacas = [];
            $aviso = 'Alguna de las butacas marcadas se acaba de vender: elige otras.';
        } else {
            $estado = ST3;
        }
        break;

    // T4: ST3 + Comprar. Antes: AC4 (leer el comprador). PL5 datos válidos; AC5 vender (transacción); PL6 vendidas
    case 4:
        $nombre = entrada($_POST, 'nombre');
        $email = entrada($_POST, 'email');
        $errores = validarComprador($nombre, $email);
        $pl5 = $errores === [];
        if ($pl5) {
            // no se pregunta antes si siguen libres: se intenta vender y la clave primaria de "entradas" decide
            $idCompra = vender($funcion, $butacas, $nombre, $email);
            $pl6 = $idCompra !== null;
            if ($pl6) {
                $estado = ST4;
                $compra = compra($idCompra);
            } else {
                $estado = ST2;
                $butacas = [];
                $aviso = 'Otra persona acaba de comprar alguna de esas butacas: no se ha cobrado nada. Elige otras.';
            }
        }
        break;

    // T5: ST2 o ST3 + Volver: al paso anterior (de los datos al plano, con las butacas marcadas; del plano a la cartelera)
    case 5:
        $estado = $estado === ST3 ? ST2 : ST1;
        break;

    // T6: ST1 + Consultar. Antes: AC6 (buscar la compra). PL7 el localizador es auténtico y el correo coincide
    case 6:
        $compra = compraDeLocalizador(entrada($_POST, 'localizador'), entrada($_POST, 'email'));
        $pl7 = $compra !== null;
        if ($pl7) {
            $estado = ST5;
        } else {
            $estado = ST1;
            // el mismo mensaje falle lo que falle: no se dice si el localizador existe
            $aviso = 'No hay ninguna compra con ese localizador y ese correo.';
        }
        break;

    // T7: ST5 + Anular. PL8 la función no se ha celebrado; AC7 borrar la compra
    case 7:
        $pl8 = (bool) $compra['futura'];
        if ($pl8) {
            anular($compra['id']);
            $estado = ST1;
            $aviso = 'Compra anulada: vuelven a estar libres ' . count($compra['butacas']) . ' butacas de «' . $compra['obra'] . '».';
        } else {
            $aviso = 'La función ya se ha celebrado: la compra no se puede anular.';
        }
        break;

    // T1: cualquier estado + Carga (y los eventos que no se esperan): la cartelera
    case 1:
    default:
        $estado = ST1;
}

// salidas (ES): lo que hay que consultar para dibujar la página del nuevo estado
$cartel = $estado === ST1 ? funcionesEnCartel() : [];
$ocupadas = $estado === ST2 ? butacasOcupadas($funcion['id']) : [];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entradas del salón de actos</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main>
        <h1>🎭 Salón de actos del IES de Rodeira</h1>
        <!-- el aviso de la transición (escapado) -->
        <?php if ($aviso !== ''): ?>
            <p class="aviso"><?= e($aviso) ?></p>
        <?php endif; ?>

        <!-- ES0 / ES1 (ST1): la cartelera, con las butacas libres y un botón «Elegir butacas» por función -->
        <?php if ($estado === ST1): ?>
            <h2>Cartelera</h2>
            <form method="post">
                <table>
                    <tr><th>Obra</th><th>Fecha</th><th>Precio</th><th>Butacas libres</th><th></th></tr>
                    <?php foreach ($cartel as $fila): ?>
                        <tr>
                            <td><strong><?= e($fila['obra']) ?></strong><br><small><?= e($fila['grupo']) ?></small></td>
                            <td><?= e(fecha($fila['fecha'])) ?></td>
                            <td><?= e(euros($fila['precio'])) ?></td>
                            <?php if ($fila['libres'] > 0): ?>
                                <td><?= e($fila['libres']) ?> de <?= FILAS * BUTACAS ?></td>
                                <td><button name="elegir" value="<?= e($fila['id']) ?>">Elegir butacas</button></td>
                            <?php else: ?>
                                <td colspan="2" class="agotadas">Entradas agotadas</td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <?php guardar(ST1); ?>
            </form>
            <!-- formulario «Consultar una compra» (localizador y correo) -->
            <h2>Consultar una compra</h2>
            <form method="post" class="ficha">
                <label>Localizador <input name="localizador" maxlength="20" placeholder="17-A3F29C"></label>
                <label>Correo electrónico <input name="email" maxlength="120"></label>
                <button name="consultar">Consultar</button>
                <?php guardar(ST1); ?>
            </form>
        <?php endif; ?>

        <!-- ES2 / ES3 (ST2): el plano de la sala: una casilla por butaca (las vendidas, desactivadas), «Continuar» y «Volver» -->
        <?php if ($estado === ST2): ?>
            <h2><?= e($funcion['obra']) ?></h2>
            <p><?= e(fecha($funcion['fecha'])) ?> · <?= e(euros($funcion['precio'])) ?> por entrada · quedan <?= e($funcion['libres']) ?> butacas</p>
            <form method="post">
                <table class="sala">
                    <caption>ESCENARIO</caption>
                    <?php for ($f = 1; $f <= FILAS; $f++): ?>
                        <tr>
                            <th>Fila <?= $f ?></th>
                            <?php for ($b = 1; $b <= BUTACAS; $b++): ?>
                                <?php $butaca = "$f-$b"; ?>
                                <td<?= in_array($butaca, $ocupadas, true) ? ' class="vendida"' : '' ?>>
                                    <label><input type="checkbox" name="butacas[]" value="<?= $butaca ?>"
                                        <?= in_array($butaca, $ocupadas, true) ? 'disabled' : '' ?>
                                        <?= in_array($butaca, $butacas, true) ? 'checked' : '' ?>><?= $b ?></label>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </table>
                <p><button name="continuar">Continuar</button> <button name="volver">Volver</button></p>
                <?php guardar(ST2, ['funcion' => $funcion['id']]); ?>
            </form>
        <?php endif; ?>

        <!-- ES4 / ES5 (ST3): el resumen (butacas y total) y el formulario del comprador, con sus errores -->
        <?php if ($estado === ST3): ?>
            <h2><?= e($funcion['obra']) ?></h2>
            <p><?= e(fecha($funcion['fecha'])) ?></p>
            <p>Butacas: <strong><?= e(textoButacas($butacas)) ?></strong></p>
            <p>Total: <strong><?= e(euros($funcion['precio'] * count($butacas))) ?></strong>
                (<?= count($butacas) ?> × <?= e(euros($funcion['precio'])) ?>)</p>
            <form method="post" class="ficha">
                <label>Nombre y apellidos <input name="nombre" maxlength="80" value="<?= e($nombre) ?>"></label>
                <?php if (isset($errores['nombre'])): ?><p class="error"><?= e($errores['nombre']) ?></p><?php endif; ?>
                <label>Correo electrónico <input name="email" maxlength="120" value="<?= e($email) ?>"></label>
                <?php if (isset($errores['email'])): ?><p class="error"><?= e($errores['email']) ?></p><?php endif; ?>
                <p><button name="comprar">Comprar</button> <button name="volver">Volver</button></p>
                <?php guardar(ST3, ['funcion' => $funcion['id'], 'butacas' => implode(',', $butacas)]); ?>
            </form>
        <?php endif; ?>

        <!-- ES6 (ST4) y ES7 (ST5): el justificante de la compra con su localizador -->
        <?php if ($estado === ST4 || $estado === ST5): ?>
            <h2><?= $estado === ST4 ? 'Compra realizada' : 'Tu compra' ?></h2>
            <dl class="justificante">
                <dt>Localizador</dt><dd><code><?= e(localizador($compra['id'])) ?></code></dd>
                <dt>Obra</dt><dd><?= e($compra['obra']) ?></dd>
                <dt>Fecha</dt><dd><?= e(fecha($compra['fecha'])) ?></dd>
                <dt>Butacas</dt><dd><?= e(textoButacas($compra['butacas'])) ?></dd>
                <dt>Total</dt><dd><?= e(euros($compra['total'])) ?></dd>
                <dt>A nombre de</dt><dd><?= e($compra['nombre']) ?></dd>
            </dl>
            <?php if ($estado === ST4): ?>
                <p>Guarda el localizador: con él y con tu correo puedes consultar o anular la compra.</p>
            <?php endif; ?>
            <form method="post">
                <!-- en ST5, el botón «Anular la compra»; el localizador y el correo viajan en campos ocultos -->
                <?php if ($estado === ST5): ?>
                    <button name="anular">Anular la compra</button>
                    <?php guardar(ST5, ['localizador' => localizador($compra['id']), 'email' => $compra['email']]); ?>
                <?php endif; ?>
                <button>Volver a la cartelera</button>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>

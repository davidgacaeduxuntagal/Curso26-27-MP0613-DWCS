<?php
/*
 * >>> PASO 2 de 6: conexión PDO, esqueleto del autómata (constantes, tabla, estado y evento), T1 y la cartelera con las butacas libres <<<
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
// TODO: variables de la página: la función elegida y las butacas marcadas
// TODO: variables de la página: los datos del comprador y sus errores
// TODO: variables de la página: la compra que se muestra

// TODO: AC1 y PL0 (antes de cualquier transición salvo T1): recuperar las variables del estado y comprobar que son posibles
    // TODO: en ST3, además, las butacas elegidas (las mismas reglas que al marcarlas)
    // TODO: en ST5, la compra: el localizador y el correo tienen que seguir siendo los de una compra

// las transiciones: un case por transición de la tabla
switch ($transicion) {
    // TODO: T2: ST1 + Elegir. Antes: AC2 (leer la función). PL1 existe, PL2 está a la venta

    // TODO: T3: ST2 + Continuar. Antes: AC3 (leer las butacas marcadas). PL3 selección válida, PL4 todas libres

    // TODO: T4: ST3 + Comprar. Antes: AC4 (leer el comprador). PL5 datos válidos; AC5 vender (transacción); PL6 vendidas

    // TODO: T5: ST2 o ST3 + Volver: al paso anterior (de los datos al plano, con las butacas marcadas; del plano a la cartelera)

    // TODO: T6: ST1 + Consultar. Antes: AC6 (buscar la compra). PL7 el localizador es auténtico y el correo coincide

    // TODO: T7: ST5 + Anular. PL8 la función no se ha celebrado; AC7 borrar la compra

    // T1: cualquier estado + Carga (y los eventos que no se esperan): la cartelera
    case 1:
    default:
        $estado = ST1;
}

// salidas (ES): lo que hay que consultar para dibujar la página del nuevo estado
$cartel = $estado === ST1 ? funcionesEnCartel() : [];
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
            <!-- TODO: formulario «Consultar una compra» (localizador y correo) -->
        <?php endif; ?>

        <!-- TODO: ES2 / ES3 (ST2): el plano de la sala: una casilla por butaca (las vendidas, desactivadas), «Continuar» y «Volver» -->

        <!-- TODO: ES4 / ES5 (ST3): el resumen (butacas y total) y el formulario del comprador, con sus errores -->

        <!-- TODO: ES6 (ST4) y ES7 (ST5): el justificante de la compra con su localizador -->
                <!-- TODO: en ST5, el botón «Anular la compra»; el localizador y el correo viajan en campos ocultos -->
    </main>
</body>

</html>

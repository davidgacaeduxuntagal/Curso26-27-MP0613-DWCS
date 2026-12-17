<?php
/*
 * >>> PASO 1 de 6: descomposición a partir del autómata (solo TODOs, sin código PHP) <<<
 *
 * TAREA-04 AVANZADA: Entradas del salón de actos
 *  index.php — El autómata de la página (DIAGRAMA ESTADO-TRANSICION/Automata-EntradasTeatro.pdf).
 *  Una única página que se envía a sí misma por POST. El estado de la PÁGINA viaja en campos ocultos; los datos
 *  de verdad (funciones, butacas vendidas, compras) están en la base de datos y se consultan en cada petición.
 */
// TODO: incluir bd.php (acceso a la base de datos) y funciones.php (ayudas)

// TODO: constantes del autómata: estados (ST) y eventos entrantes (EE)

// TODO: tabla de eventos-estados: $automata[estado][evento] = número de transición (null es ---)

// TODO: evento(): int -> qué evento entrante ha llegado (qué botón se ha pulsado)

// TODO: guardar(int $estado, array $campos): void -> AC9: el estado y sus variables, en campos ocultos

// TODO: estado y evento: el estado llega en un campo oculto (si no es un estado del autómata, ST0) y la tabla dice la transición
// TODO: variables de la página: la función elegida y las butacas marcadas
// TODO: variables de la página: los datos del comprador y sus errores
// TODO: variables de la página: la compra que se muestra

// TODO: AC1 y PL0 (antes de cualquier transición salvo T1): recuperar las variables del estado y comprobar que son posibles
    // TODO: en ST3, además, las butacas elegidas (las mismas reglas que al marcarlas)
    // TODO: en ST5, la compra: el localizador y el correo tienen que seguir siendo los de una compra

// TODO: las transiciones: un case por transición de la tabla
    // TODO: T2: ST1 + Elegir. Antes: AC2 (leer la función). PL1 existe, PL2 está a la venta
    // TODO: T3: ST2 + Continuar. Antes: AC3 (leer las butacas marcadas). PL3 selección válida, PL4 todas libres
    // TODO: T4: ST3 + Comprar. Antes: AC4 (leer el comprador). PL5 datos válidos; AC5 vender (transacción); PL6 vendidas
    // TODO: T5: ST2 o ST3 + Volver: al paso anterior (de los datos al plano, con las butacas marcadas; del plano a la cartelera)
    // TODO: T6: ST1 + Consultar. Antes: AC6 (buscar la compra). PL7 el localizador es auténtico y el correo coincide
    // TODO: T7: ST5 + Anular. PL8 la función no se ha celebrado; AC7 borrar la compra

// TODO: salidas (ES): lo que hay que consultar para dibujar la página del nuevo estado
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
        <!-- TODO: el aviso de la transición (escapado) -->

        <!-- TODO: ES0 / ES1 (ST1): la cartelera, con las butacas libres y un botón «Elegir butacas» por función -->
            <!-- TODO: formulario «Consultar una compra» (localizador y correo) -->

        <!-- TODO: ES2 / ES3 (ST2): el plano de la sala: una casilla por butaca (las vendidas, desactivadas), «Continuar» y «Volver» -->

        <!-- TODO: ES4 / ES5 (ST3): el resumen (butacas y total) y el formulario del comprador, con sus errores -->

        <!-- TODO: ES6 (ST4) y ES7 (ST5): el justificante de la compra con su localizador -->
                <!-- TODO: en ST5, el botón «Anular la compra»; el localizador y el correo viajan en campos ocultos -->
    </main>
</body>

</html>

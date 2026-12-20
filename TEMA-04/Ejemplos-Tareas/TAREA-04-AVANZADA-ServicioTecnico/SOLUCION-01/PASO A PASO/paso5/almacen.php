<?php
/*
 * >>> PASO 5 de 7: el autómata en la base de datos: la tabla, transitar() con transacción, FOR UPDATE, versión (PL0) e historial; T5, T6 y T7 <<<
 *
 * TAREA-04 AVANZADA: Servicio técnico
 *  almacen.php — El stock de piezas y la entrada de mercancía. Cuando entra stock, el programa genera el evento
 *  INTERNO HayPiezas para las reparaciones que esperaban: nadie tiene que acordarse de pulsar nada.
 */
// TODO: incluir bd.php, automata.php y plantilla.php

// TODO: entrada de mercancía (POST): validar pieza y cantidad, reponer(), avisarEsperando() (evento interno) y redirigir con el resultado

// TODO: el aviso después de redirigir: ?pasan=n dice cuántas reparaciones han dejado de esperar (n es un entero, no un texto libre)

// TODO: la página: el catálogo con el stock y las unidades que esperan las reparaciones, y el formulario de entrada

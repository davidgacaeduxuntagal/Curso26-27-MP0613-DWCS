<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-04 BÁSICA: Notas de los módulos del ciclo DAW
 *  - index.php: formulario GET (módulo y evaluación); muestra las notas de los alumnos y las estadísticas
 *  - conexion.php: conectar() con mysqli; consultas.php: todo el SQL, con consultas preparadas;
 *    funciones.php: e() y las ayudas para escribir las notas; config.php: datos de conexión y reglas fijas
 *  - la base de datos se crea con ../notas.sql
 */

// TODO: incluir conexion.php, consultas.php y funciones.php

// TODO: entrada de datos: módulo y evaluación elegidos en el formulario (GET)
// TODO: las notas que se van a mostrar (vacío mientras no se elija un módulo válido)
// TODO: las estadísticas del módulo (null si no hay notas)

// TODO: conectar y leer de la base de datos dentro de try/catch: si falla (mysqli_sql_exception), un mensaje amable y sin detalles técnicos
    // TODO: leer los módulos de la base de datos (para el select y para validar)
    // TODO: validar lo elegido: el módulo debe existir en la base de datos y la evaluación debe ser 1, 2, 3 o final
    // TODO: si lo elegido es correcto, leer las notas de los alumnos del módulo en esa evaluación
        // TODO: y, si hay notas, calcular sus estadísticas con funciones agregadas
    // TODO: cerrar la conexión (opcional: PHP la cierra al terminar el script)

// TODO: ¿se muestra el resultado? Solo si se ha elegido algo, es correcto y la base de datos ha respondido
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notas del ciclo DAW · IES de Rodeira</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Notas del ciclo DAW</h1>
    <p>IES de Rodeira · Consulta de calificaciones por módulo y evaluación</p>
</header>
<main>
    <!-- TODO: mensaje de error de la base de datos -->

    <!-- TODO: errores de validación -->

    <form method="get" class="filtro">
        <label>Módulo
            <select name="modulo">
                <option value="">Elige un módulo</option>
                <!-- TODO: una opción por módulo de la base de datos; queda marcada la elegida -->
            </select>
        </label>
        <label>Evaluación
            <select name="evaluacion">
                <!-- TODO: una opción por evaluación (EVALUACIONES de config.php); queda marcada la elegida -->
            </select>
        </label>
        <button>Ver notas</button>
    </form>

    <!-- TODO: resultado: el módulo elegido (código, nombre, curso y horas) y la evaluación -->
            <!-- TODO: tabla de notas: alumno (apellidos, nombre), nota ("NP" si es NULL) y aprobado / suspenso / no presentado -->
            <!-- TODO: estadísticas del módulo (calculadas en la base de datos con COUNT, AVG, MAX, MIN y SUM) -->
</main>
<footer>
    <p>CFGS Desarrollo de Aplicaciones Web · IES de Rodeira</p>
</footer>
</body>
</html>

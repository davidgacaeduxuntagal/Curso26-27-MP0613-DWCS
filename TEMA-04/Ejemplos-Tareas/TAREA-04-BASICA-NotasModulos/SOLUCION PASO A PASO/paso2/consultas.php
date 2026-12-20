<?php
/*
 * consultas.php — Todo el SQL de la aplicación (mysqli)
 *  Cada función recibe la conexión ($bd) y devuelve arrays: las páginas no escriben SQL.
 *  Los datos que elige el usuario (módulo y evaluación) van SIEMPRE en consultas preparadas, nunca concatenados.
 *  Si algo falla, mysqli lanza una mysqli_sql_exception (ver conectar()), que se captura en index.php.
 */
declare(strict_types=1);

// incluir config.php (NOTA_APROBADO)
require_once __DIR__ . '/config.php';

// función modulos(mysqli $bd): array -> [código => fila con codigo, nombre, curso y horas], por curso y código
function modulos(mysqli $bd): array
{
    // La consulta no lleva ningún dato del usuario: basta con query(), que devuelve un objeto mysqli_result
    $resultado = $bd->query('SELECT codigo, nombre, curso, horas FROM modulos ORDER BY curso, codigo');
    $modulos = [];
    while ($fila = $resultado->fetch_assoc()) {      // fetch_assoc() devuelve null cuando no quedan filas
        $modulos[$fila['codigo']] = $fila;           // el código como clave: así se valida con isset()
    }
    $resultado->free();                              // libera la memoria del resultado (opcional)
    return $modulos;
}

// TODO: función notas(mysqli $bd, string $modulo, string $evaluacion): array -> apellidos, nombre y nota de cada alumno, por apellidos; la "final" es la media (AVG ... GROUP BY)

// TODO: función estadisticas(mysqli $bd, string $modulo, string $evaluacion): array -> alumnos, presentados, media, máxima, mínima, aprobados y no presentados con funciones agregadas (COUNT, AVG, MAX, MIN, SUM)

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

// función notas(mysqli $bd, string $modulo, string $evaluacion): array -> apellidos, nombre y nota de cada alumno, por apellidos; la "final" es la media (AVG ... GROUP BY)
function notas(mysqli $bd, string $modulo, string $evaluacion): array
{
    if ($evaluacion === 'final') {
        // Una fila por alumno con la media de sus notas. AVG ignora los NULL: la media es la de las evaluaciones
        // a las que se ha presentado (6,00 + NP + 8,00 da 7,00), y si no se ha presentado a ninguna, AVG da NULL.
        // ROUND(..., 2) redondea en la base de datos: lo que se ve (4,95) es lo mismo que se compara con el 5.
        $sql = 'SELECT a.apellidos, a.nombre, ROUND(AVG(n.nota), 2) AS nota
                FROM notas n JOIN alumnos a ON a.id = n.alumno
                WHERE n.modulo = ?
                GROUP BY a.id, a.apellidos, a.nombre
                ORDER BY a.apellidos, a.nombre';
        $sentencia = $bd->prepare($sql);
        $sentencia->bind_param('s', $modulo);                     // 's' = el único ? es un string
    } else {
        $sql = 'SELECT a.apellidos, a.nombre, n.nota
                FROM notas n JOIN alumnos a ON a.id = n.alumno
                WHERE n.modulo = ? AND n.evaluacion = ?
                ORDER BY a.apellidos, a.nombre';
        $numero = (int) $evaluacion;
        $sentencia = $bd->prepare($sql);
        // una letra por cada ?, en orden: 's' string, 'i' entero, 'd' decimal (double), 'b' binario.
        // bind_param recibe las variables POR REFERENCIA: no admite expresiones como (int) $evaluacion
        $sentencia->bind_param('si', $modulo, $numero);
    }
    $sentencia->execute();
    $resultado = $sentencia->get_result();              // un mysqli_result, como el que devuelve query()
    $filas = $resultado->fetch_all(MYSQLI_ASSOC);       // todas las filas de golpe, como arrays asociativos
    $sentencia->close();
    return $filas;
}

// TODO: función estadisticas(mysqli $bd, string $modulo, string $evaluacion): array -> alumnos, presentados, media, máxima, mínima, aprobados y no presentados con funciones agregadas (COUNT, AVG, MAX, MIN, SUM)

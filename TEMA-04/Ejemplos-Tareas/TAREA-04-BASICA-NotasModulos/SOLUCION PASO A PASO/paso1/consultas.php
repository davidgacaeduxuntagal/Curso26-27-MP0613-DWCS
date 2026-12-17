<?php
/*
 * consultas.php — Todo el SQL de la aplicación (mysqli)
 *  Cada función recibe la conexión ($bd) y devuelve arrays: las páginas no escriben SQL.
 *  Los datos que elige el usuario (módulo y evaluación) van SIEMPRE en consultas preparadas, nunca concatenados.
 *  Si algo falla, mysqli lanza una mysqli_sql_exception (ver conectar()), que se captura en index.php.
 */

// TODO: incluir config.php (NOTA_APROBADO)

// TODO: función modulos(mysqli $bd): array -> [código => fila con codigo, nombre, curso y horas], por curso y código

// TODO: función notas(mysqli $bd, string $modulo, string $evaluacion): array -> apellidos, nombre y nota de cada alumno, por apellidos; la "final" es la media (AVG ... GROUP BY)

// TODO: función estadisticas(mysqli $bd, string $modulo, string $evaluacion): array -> alumnos, presentados, media, máxima, mínima, aprobados y no presentados con funciones agregadas (COUNT, AVG, MAX, MIN, SUM)

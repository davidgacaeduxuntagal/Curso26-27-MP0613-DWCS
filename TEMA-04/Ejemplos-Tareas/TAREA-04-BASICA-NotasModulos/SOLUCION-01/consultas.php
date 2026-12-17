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
    // En PHP 8.2 o posterior, prepare + bind_param + execute + get_result se pueden escribir en una línea:
    //     $filas = $bd->execute_query($sql, [$modulo, $numero])->fetch_all(MYSQLI_ASSOC);
    // (los valores van en un array y se envían como texto: no hace falta la cadena de tipos 'si').
    // Lo que NO hay que usar es $bd->stmt_init() + $sentencia->prepare(): está obsoleto en PHP 8.6;
    // $bd->prepare() hace lo mismo en un solo paso.
    return $filas;
}

// función estadisticas(mysqli $bd, string $modulo, string $evaluacion): array -> alumnos, presentados, media, máxima, mínima, aprobados y no presentados con funciones agregadas (COUNT, AVG, MAX, MIN, SUM)
function estadisticas(mysqli $bd, string $modulo, string $evaluacion): array
{
    // Las funciones agregadas sin GROUP BY devuelven UNA sola fila:
    //  - COUNT(*) cuenta filas (alumnos); COUNT(nota) cuenta solo las notas que no son NULL (presentados);
    //  - AVG, MAX y MIN ignoran los NULL: la media es la de los presentados (un NP no cuenta como un 0);
    //  - nota >= ? vale 1 (cierto), 0 (falso) o NULL (si la nota es NULL): SUM(...) cuenta los aprobados;
    //  - nota IS NULL vale 1 o 0: SUM(...) cuenta los no presentados.
    // Si no hay ninguna fila, COUNT da 0, pero AVG, MAX, MIN y SUM dan NULL.
    $columnas = 'COUNT(*), COUNT(nota), AVG(nota), MAX(nota), MIN(nota), SUM(nota >= ?), SUM(nota IS NULL)';
    $aprobado = NOTA_APROBADO;      // bind_param no admite constantes (recibe variables por referencia)
    if ($evaluacion === 'final') {
        // Las mismas columnas, pero sobre la tabla de notas finales (una fila por alumno) que se calcula en una
        // subconsulta, con el mismo SELECT ... GROUP BY que la tabla de la página.
        $sql = "SELECT $columnas
                FROM (SELECT alumno, ROUND(AVG(nota), 2) AS nota
                      FROM notas WHERE modulo = ? GROUP BY alumno) AS finales";
        $sentencia = $bd->prepare($sql);
        // los ? se rellenan en el orden en que aparecen en el SQL: primero el de SUM(nota >= ?), después el módulo
        $sentencia->bind_param('ds', $aprobado, $modulo);
    } else {
        $sql = "SELECT $columnas FROM notas WHERE modulo = ? AND evaluacion = ?";
        $numero = (int) $evaluacion;
        $sentencia = $bd->prepare($sql);
        $sentencia->bind_param('dsi', $aprobado, $modulo, $numero);
    }
    $sentencia->execute();

    // Otra forma de leer el resultado: bind_result() asocia cada columna, en orden, a una variable, y cada
    // fetch() copia la fila siguiente en esas variables (devuelve true, o null cuando no quedan filas).
    // Es cómodo cuando se sabe exactamente qué columnas hay; get_result() + fetch_assoc() lo es cuando se
    // quieren arrays. Aquí hay una sola fila, así que basta con un fetch() (sin while).
    $sentencia->bind_result($alumnos, $presentados, $media, $maxima, $minima, $aprobados, $noPresentados);
    $sentencia->fetch();
    $sentencia->close();

    // COUNT llega como entero; AVG, MAX, MIN y SUM, como texto (DECIMAL) o null: se convierten a int y float
    return [
        'alumnos' => (int) $alumnos,
        'presentados' => (int) $presentados,
        'media' => $media === null ? null : (float) $media,
        'maxima' => $maxima === null ? null : (float) $maxima,
        'minima' => $minima === null ? null : (float) $minima,
        'aprobados' => (int) $aprobados,             // (int) null = 0: sin filas, SUM da NULL
        'no_presentados' => (int) $noPresentados,
    ];
}

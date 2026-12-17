<?php
declare(strict_types=1);
/*
 * funciones.php — Funciones de ayuda: escapar, leer y validar la entrada, paginación y mensajes
 *  No acceden a la base de datos: se pueden probar y depurar por separado.
 */
// incluir config.php (constantes) y Comic.php (validarComic devuelve un Comic)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Comic.php';

// e(mixed $texto): string -> htmlspecialchars para escribir cualquier dato en la página
function e(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// TODO: entrada(array $origen, string $campo): string -> el campo de $_GET o $_POST sin espacios sobrantes ('' si no llega o no es texto)

// TODO: enteroPositivo(mixed $valor): ?int -> el valor como entero >= 1, o null (para ids, editorial y página)

// TODO: numeroPaginas(int $total, int $porPagina): int -> páginas necesarias; al menos 1 aunque no haya cómics

// TODO: enlacePagina(int $pagina, string $orden, ?int $editorial): string -> "index.php?pagina=2&orden=anio&editorial=3" (conserva filtro y orden)

// TODO: redirigir(string $url): never -> header('Location: ...') y terminar

// TODO: mensaje(string $clave): ?array -> ['tipo' => ..., 'texto' => ...] después de redirigir, SOLO de una lista fija

// TODO: datosDelFormulario(array $post): array -> los campos enviados, como texto (leido: true si la casilla llega marcada)

// TODO: datosDeComic(Comic $comic): array -> los datos de un cómic guardado, como texto, para rellenar el formulario

// TODO: validarComic(array $datos, array $editoriales): array -> [Comic con los tipos correctos, errores campo => mensaje]

// TODO: errorCampo(array $errores, string $campo): string -> el mensaje de error del campo ('' si no tiene)

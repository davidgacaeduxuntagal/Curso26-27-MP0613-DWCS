<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs y esqueleto HTML, sin código PHP ni JavaScript) <<<
 *
 * funciones.php: funciones auxiliares de index.php y comprobar.php. No escriben nada en la página.
 * Una inscripción es un array ['nombre' => ..., 'correo' => ..., 'curso' => '3ESO', 'turno' => 'lunes', 'fecha' => ...].
 */
// TODO: función e(texto): string -> escapar un texto para escribirlo en el HTML

// TODO: función texto(valor): string -> lo recibido sin espacios a los lados ('' si no es una cadena: nombre[]=x llega como array)

// TODO: función correoValido(correo): bool -> formato de correo (filter_var) y longitud máxima; la usan index.php y comprobar.php

// TODO: función validarInscripcion(datos): array -> [inscripción limpia, errores por campo]; nunca te fíes del navegador

// TODO: función leerInscripciones(): array -> la lista del fichero JSON (la primera vez copia las de ejemplo); si está roto, JsonException

// TODO: función guardarInscripciones(lista): bool -> escribir el JSON con LOCK_EX (nadie más escribe a la vez)

// TODO: función inscritosEn(lista, turno): array -> las inscripciones de ese turno, por orden de llegada

// TODO: función plazasLibres(lista, turno): int -> plazas del turno menos inscritos (nunca menos de 0)

// TODO: función estaInscrito(lista, correo): bool -> ¿ya hay una inscripción con ese correo (en cualquier turno)?

// TODO: función erroresDisponibilidad(inscripción, lista): array -> correo repetido o turno sin plazas (se comprueba al guardar)

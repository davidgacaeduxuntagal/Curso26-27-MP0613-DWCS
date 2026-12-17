<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP ni JavaScript) <<<
 *
 * TAREA-07 BÁSICA: API de horarios del bus urbano (datos abiertos, solo lectura)
 *  - Único punto de entrada (controlador frontal): todas las peticiones llegan aquí y una tabla
 *    "expresión regular de la ruta => acción" decide qué función de src/acciones.php responde.
 *  - Respuestas JSON; los errores se lanzan como ErrorApi y se responden como application/problem+json.
 *  - Arrancar (desde la carpeta de la solución):   php -S localhost:8000 -t public public/index.php
 *    y abrir http://localhost:8000/api/v1/lineas o la página http://localhost:8000/horarios.html
 */
declare(strict_types=1);

// TODO: con php -S, dejar que sirva tal cual los ficheros que existen (horarios.html, horarios.js, estilos.css, openapi.yaml)

// TODO: cargar la configuración y las funciones; los avisos de PHP se convierten en excepciones (una API no mezcla avisos con el JSON)

// TODO: tabla de rutas: expresión regular de la ruta => acción ({id} solo admite cifras)
    // TODO: rutas de las paradas: las de una línea, la búsqueda por nombre y los próximos autobuses

// TODO: buscar la ruta y responder: 404 si no existe, 405 + Allow si el método no se admite, ErrorApi -> problem+json y 500 sin detalles
    // TODO: OPTIONS (también la "comprobación previa" CORS del navegador): qué métodos se admiten, sin ejecutar la acción
    // TODO: Cache-Control: los horarios cambian poco; los próximos autobuses dependen de la hora
